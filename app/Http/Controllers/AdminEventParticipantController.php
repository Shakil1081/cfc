<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDonation;
use App\Models\EventParticipant;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Event participants: existing members and guests, each with a fee (member fee / guest fee) and fee payments. */
class AdminEventParticipantController extends Controller
{
    public const METHODS = [
        'cash' => 'নগদ', 'bkash' => 'বিকাশ', 'nagad' => 'নগদ (Nagad)', 'rocket' => 'রকেট', 'bank' => 'ব্যাংক',
    ];

    private const APPROVED = ['verified', 'id_card_issued'];

    private function participants(Event $event, Request $request)
    {
        $q = $event->participants()
            ->with(['member', 'broughtBy'])
            ->withSum(['payments as paid_sum' => fn ($p) => $p->where('status', 'verified')], 'amount')
            ->orderByRaw("CASE WHEN type = 'member' THEN 0 ELSE 1 END")
            ->orderBy('id');

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $q->where(function ($w) use ($s) {
                $w->where('guest_name', 'like', "%{$s}%")->orWhere('guest_phone', 'like', "%{$s}%")
                  ->orWhereHas('member', fn ($m) => $m->where('name_bn', 'like', "%{$s}%")
                      ->orWhere('name_en', 'like', "%{$s}%")->orWhere('member_id', 'like', "%{$s}%")
                      ->orWhere('phone', 'like', "%{$s}%"));
            });
        }

        $list = $q->get();
        if ($request->filled('pay')) {
            $list = $list->filter(fn ($p) => $p->pay_status === $request->pay)->values();
        }

        return $list;
    }

    public function index(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $list = $this->participants($event, $request);

        $all = $event->participants()
            ->withSum(['payments as paid_sum' => fn ($p) => $p->where('status', 'verified')], 'amount')->get();
        $stats = [
            'members' => $all->where('type', 'member')->count(),
            'guests' => $all->where('type', 'guest')->count(),
            'fee' => $all->sum(fn ($p) => (float) $p->fee),
            'paid' => $all->sum(fn ($p) => $p->paid),
            'due' => $all->sum(fn ($p) => $p->due),
            'unpaid' => $all->whereIn('pay_status', ['unpaid', 'partial'])->count(),
        ];

        $activities = Member::ACTIVITIES;
        $payFor = $request->filled('pay_for') ? $event->participants()->with('member')->find($request->pay_for) : null;

        return view('admin.events.participants', compact('event', 'list', 'stats', 'activities', 'payFor'));
    }

    /** JSON member search for the "add member" box. */
    public function search(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $s = trim((string) $request->q);
        if (mb_strlen($s) < 1) {
            return response()->json([]);
        }
        $taken = $event->participants()->whereNotNull('member_id')->pluck('member_id')->all();

        $rows = Member::whereIn('status', self::APPROVED)
            ->where(fn ($w) => $w->where('name_bn', 'like', "%{$s}%")->orWhere('name_en', 'like', "%{$s}%")
                ->orWhere('member_id', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%"))
            ->orderBy('name_bn')->limit(15)->get(['id', 'name_bn', 'name_en', 'member_id', 'phone', 'photo_path']);

        return response()->json($rows->map(fn ($m) => [
            'id' => $m->id,
            'name' => $m->name_bn ?: $m->name_en,
            'mid' => $m->member_id,
            'phone' => $m->phone,
            'photo' => $m->photo_url ?? null,
            'added' => in_array($m->id, $taken),
        ]));
    }

    /** Add members (one or many ids, or a whole activity group). */
    public function storeMembers(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $request->validate([
            'member_ids' => 'nullable|array|max:500',
            'member_ids.*' => 'integer',
            'activity' => 'nullable|string|max:40',
            'all_members' => 'nullable|boolean',
        ]);

        $q = Member::whereIn('status', self::APPROVED);
        if ($request->boolean('all_members')) {
            // every approved member
        } elseif ($request->filled('activity')) {
            $q->where('activities', 'like', '%"' . str_replace(['%', '_', '"'], '', $request->activity) . '"%');
        } else {
            $q->whereIn('id', (array) $request->member_ids);
        }
        $ids = $q->pluck('id');
        $taken = $event->participants()->whereNotNull('member_id')->pluck('member_id');
        $new = $ids->diff($taken);

        $now = now();
        $by = auth()->user()->name;
        $rows = $new->map(fn ($mid) => [
            'event_id' => $event->id, 'type' => 'member', 'member_id' => $mid,
            'fee' => (float) $event->member_fee, 'added_by' => $by, 'created_at' => $now, 'updated_at' => $now,
        ])->values()->all();
        foreach (array_chunk($rows, 200) as $chunk) {
            EventParticipant::insert($chunk);
        }

        $skipped = $ids->count() - $new->count();
        $msg = bn_num($new->count()) . ' জন সদস্য যোগ হয়েছে।' . ($skipped ? ' (' . bn_num($skipped) . ' জন আগেই তালিকায় ছিলেন)' : '');

        return back()->with($new->count() ? 'success' : 'error', $new->count() ? $msg : 'নতুন কেউ যোগ হয়নি — সবাই আগেই তালিকায় আছেন বা কোনো সদস্য পাওয়া যায়নি।');
    }

    public function storeGuest(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $v = $request->validate([
            'guest_name' => 'required|string|max:191',
            'guest_phone' => 'nullable|string|max:20',
            'brought_by' => 'nullable|integer|exists:members,id',
            'note' => 'nullable|string|max:255',
            'qty' => 'nullable|integer|min:1|max:20',
        ], ['guest_name.required' => 'অতিথির নাম লিখুন।']);

        $qty = (int) ($v['qty'] ?? 1);
        for ($i = 1; $i <= $qty; $i++) {
            $event->participants()->create([
                'type' => 'guest',
                'guest_name' => $qty > 1 ? $v['guest_name'] . ' (' . bn_num($i) . ')' : $v['guest_name'],
                'guest_phone' => $v['guest_phone'] ?? null,
                'brought_by' => $v['brought_by'] ?? null,
                'note' => $v['note'] ?? null,
                'fee' => (float) $event->guest_fee,
                'added_by' => auth()->user()->name,
            ]);
        }

        return back()->with('success', $qty > 1 ? bn_num($qty) . ' জন অতিথি যোগ হয়েছে।' : 'অতিথি যোগ হয়েছে।');
    }

    /** Change one person's fee (discount / waiver) or note. */
    public function update(Request $request, $pid)
    {
        $p = EventParticipant::findOrFail($pid);
        $v = $request->validate([
            'fee' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:255',
        ]);
        $p->update(['fee' => $v['fee'], 'note' => $v['note'] ?? $p->note]);

        return back()->with('success', 'ফি / নোট আপডেট হয়েছে।');
    }

    public function destroy($pid)
    {
        $p = EventParticipant::findOrFail($pid);
        if ($p->paid > 0 && !auth()->user()->isSuperAdmin()) {
            return back()->with('error', 'এই ব্যক্তি টাকা দিয়েছেন — শুধুমাত্র সুপার অ্যাডমিন তাকে তালিকা থেকে সরাতে পারেন।');
        }
        // payments stay in the event accounts; they just lose the link to the list
        $p->payments()->update(['participant_id' => null]);
        $name = $p->display_name;
        $p->delete();

        return back()->with('success', "{$name} তালিকা থেকে সরানো হয়েছে।");
    }

    /** Record a fee payment: saved as a verified event donation so it counts in the event accounts. */
    public function pay(Request $request, $pid)
    {
        $p = EventParticipant::with(['member', 'event'])->findOrFail($pid);
        $v = $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:' . implode(',', array_keys(self::METHODS)),
            'transaction_id' => 'nullable|string|max:100',
        ], ['amount.required' => 'টাকার পরিমাণ লিখুন।']);

        $receipt = DB::transaction(function () use ($p, $v) {
            $no = EventDonation::nextReceiptNo();
            EventDonation::create([
                'receipt_no' => $no,
                'event_id' => $p->event_id,
                'member_id' => $p->member?->member_id,
                'participant_id' => $p->id,
                'donor_name' => $p->display_name,
                'donor_phone' => $p->phone ?: '—',
                'amount' => $v['amount'],
                'payment_method' => $v['payment_method'],
                'transaction_id' => ($v['transaction_id'] ?? null) ?: strtoupper($v['payment_method']) . '-' . $no,
                'notes' => ($p->isGuest() ? 'অতিথি ফি' : 'সদস্য ফি') . ' (অংশগ্রহণ)',
                'status' => 'verified',
                'verified_by' => auth()->user()->name,
                'verified_at' => now(),
            ]);
            return $no;
        });

        return redirect()->route('admin.events.participants', $p->event_id)
            ->with('success', "{$p->display_name} — ৳" . bn_num(number_format($v['amount'])) . " জমা হয়েছে। রিসিট নং: {$receipt}")
            ->with('receipt_no', $receipt);
    }

    public function pdf(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $list = $this->participants($event, $request);
        $withPay = !$request->has('nopay');
        $title = mb_substr(trim(strip_tags((string) $request->input('title'))), 0, 80) ?: ($event->title_bn . ' — অংশগ্রহণকারী তালিকা');

        @set_time_limit(300);
        @ini_set('memory_limit', '512M');
        $tmp = storage_path('app/mpdf');
        if (!is_dir($tmp)) {
            @mkdir($tmp, 0775, true);
        }
        $defaults = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDefaults = (new \Mpdf\Config\FontVariables())->getDefaults();

        $build = function (?int $total) use ($event, $list, $withPay, $title, $tmp, $defaults, $fontDefaults) {
            $html = view('admin.events.participants-pdf', compact('event', 'list', 'withPay', 'title'))->render();
            $html = strtr($html, ['{PAGENO} / {nbpg}' => '{PAGENO} / ' . ($total ? bn_num($total) : '{nbpg}')]);
            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8', 'format' => 'A4',
                'margin_left' => 10, 'margin_right' => 10, 'margin_top' => 32, 'margin_bottom' => 14,
                'margin_header' => 8, 'margin_footer' => 6,
                'tempDir' => $tmp,
                'fontDir' => array_merge($defaults['fontDir'], [resource_path('fonts')]),
                'fontdata' => $fontDefaults['fontdata'] + [
                    'hindsiliguri' => ['R' => 'HindSiliguri-Regular.ttf', 'B' => 'HindSiliguri-Bold.ttf', 'useOTL' => 0xFF],
                ],
                'default_font' => 'hindsiliguri',
            ]);
            $mpdf->SetTitle($title);
            $mpdf->PageNumSubstitutions[] = ['from' => 1, 'reset' => 1, 'type' => 'bengali', 'suppress' => 'off'];
            $mpdf->WriteHTML($html);
            return $mpdf;
        };
        $mpdf = $build(count($build(null)->pages));

        $file = preg_replace('/[\\\\\/:*?"<>|]+/u', '-', $title) . '.pdf';

        return response($mpdf->Output('', \Mpdf\Output\Destination::STRING_RETURN), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"participants.pdf\"; filename*=UTF-8''" . rawurlencode($file),
            'Cache-Control' => 'no-store, private',
        ]);
    }
}
