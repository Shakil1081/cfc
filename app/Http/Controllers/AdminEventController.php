<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDonation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminEventController extends Controller
{
    /**
     * Display all events
     */
    public function index(Request $request)
    {
        $query = Event::withCount(['donations', 'participants'])->latest('event_date');

        if (in_array($request->status, ['upcoming', 'active', 'completed', 'cancelled'], true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('event_type', $request->type);
        }
        if ($request->filled('search')) {
            $s = search_term($request->search);
            $query->where(fn ($q) => $q->where('title_bn', 'like', "%{$s}%")->orWhere('title_en', 'like', "%{$s}%")->orWhere('venue', 'like', "%{$s}%"));
        }

        $events = $query->paginate(12)->withQueryString();

        $byStatus = Event::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
        $stats = [
            'total_events' => $byStatus->sum(),
            'by_status' => $byStatus,
            'upcoming' => (int) ($byStatus['upcoming'] ?? 0),
            'active' => (int) ($byStatus['active'] ?? 0),
            'total_raised' => (float) EventDonation::where('status', 'verified')->sum('amount'),
            'pending_verifications' => EventDonation::where('status', 'pending')->count(),
            'participants' => \App\Models\EventParticipant::count(),
        ];

        return view('admin.events.index', compact('events', 'stats'));
    }

    /**
     * Show create event form
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store new event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'event_type' => 'nullable|in:running,morning_exercise,badminton,entertainment,other',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:event_date',
            'event_time' => 'nullable|string|max:100',
            'is_free' => 'nullable|boolean',
            'target_fund' => 'required_unless:is_free,1|nullable|numeric|min:0',
            'min_donation' => 'nullable|numeric|min:0',
            'member_fee' => 'nullable|numeric|min:0',
            'guest_fee' => 'nullable|numeric|min:0',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'bkash_number' => 'nullable|string|max:50',
            'nagad_number' => 'nullable|string|max:50',
            'rocket_number' => 'nullable|string|max:50',
            'bank_details' => 'nullable|string',
            'status' => 'required|in:upcoming,active,completed,cancelled',
            'is_published' => 'nullable|boolean',
        ]);

        $slug = Str::slug($validated['title_en'] ?? $validated['title_bn']);
        if (empty($slug)) {
            $slug = 'event-' . time();
        }

        // Ensure unique slug
        $originalSlug = $slug;
        $count = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-" . $count++;
        }

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('events/banners', 'public');
        }

        $event = Event::create([
            'title_bn' => $validated['title_bn'],
            'title_en' => $validated['title_en'] ?? null,
            'event_type' => $validated['event_type'] ?? null,
            'is_free' => $request->boolean('is_free'),
            'slug' => $slug,
            'description' => $validated['description'],
            'venue' => $validated['venue'],
            'event_date' => $validated['event_date'],
            'end_date' => $validated['end_date'] ?? null,
            'event_time' => $validated['event_time'] ?? null,
            'target_fund' => $request->boolean('is_free') ? 0 : ($validated['target_fund'] ?? 0),
            'min_donation' => $validated['min_donation'] ?? 100,
            'member_fee' => $validated['member_fee'] ?? 0,
            'guest_fee' => $validated['guest_fee'] ?? 0,
            'banner_path' => $bannerPath,
            'bkash_number' => $validated['bkash_number'] ?? null,
            'nagad_number' => $validated['nagad_number'] ?? null,
            'rocket_number' => $validated['rocket_number'] ?? null,
            'bank_details' => $validated['bank_details'] ?? null,
            'status' => $validated['status'],
            'is_published' => $request->has('is_published'),
            'show_accounts' => $request->has('show_accounts'),
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', "নতুন ইভেন্ট '{$event->title_bn}' সফলভাবে তৈরি হয়েছে!");
    }

    /**
     * Show edit event form
     */
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update event
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title_bn' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'event_type' => 'nullable|in:running,morning_exercise,badminton,entertainment,other',
            'description' => 'required|string',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:event_date',
            'event_time' => 'nullable|string|max:100',
            'is_free' => 'nullable|boolean',
            'target_fund' => 'required_unless:is_free,1|nullable|numeric|min:0',
            'min_donation' => 'nullable|numeric|min:0',
            'member_fee' => 'nullable|numeric|min:0',
            'guest_fee' => 'nullable|numeric|min:0',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'bkash_number' => 'nullable|string|max:50',
            'nagad_number' => 'nullable|string|max:50',
            'rocket_number' => 'nullable|string|max:50',
            'bank_details' => 'nullable|string',
            'status' => 'required|in:upcoming,active,completed,cancelled',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('banner')) {
            if ($event->banner_path && Storage::disk('public')->exists($event->banner_path)) {
                Storage::disk('public')->delete($event->banner_path);
            }
            $event->banner_path = $request->file('banner')->store('events/banners', 'public');
        }

        $event->update([
            'title_bn' => $validated['title_bn'],
            'title_en' => $validated['title_en'] ?? null,
            'event_type' => $validated['event_type'] ?? null,
            'is_free' => $request->boolean('is_free'),
            'description' => $validated['description'],
            'venue' => $validated['venue'],
            'event_date' => $validated['event_date'],
            'end_date' => $validated['end_date'] ?? null,
            'event_time' => $validated['event_time'] ?? null,
            'target_fund' => $request->boolean('is_free') ? 0 : ($validated['target_fund'] ?? 0),
            'min_donation' => $validated['min_donation'] ?? 100,
            'member_fee' => $validated['member_fee'] ?? 0,
            'guest_fee' => $validated['guest_fee'] ?? 0,
            'bkash_number' => $validated['bkash_number'] ?? null,
            'nagad_number' => $validated['nagad_number'] ?? null,
            'rocket_number' => $validated['rocket_number'] ?? null,
            'bank_details' => $validated['bank_details'] ?? null,
            'status' => $validated['status'],
            'is_published' => $request->has('is_published'),
            'show_accounts' => $request->has('show_accounts'),
        ]);

        return redirect()->route('admin.events.index')
            ->with('success', 'ইভেন্টের তথ্য সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Delete event
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        if ($event->banner_path && Storage::disk('public')->exists($event->banner_path)) {
            Storage::disk('public')->delete($event->banner_path);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'ইভেন্টটি সফলভাবে মুছে ফেলা হয়েছে।');
    }

    /**
     * List all donations and verify payments for an event
     */
    public function donations(Request $request, $id)
    {
        $event = Event::withCount('donations')->findOrFail($id);

        $query = $event->donations()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = search_term($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                  ->orWhere('donor_name', 'like', "%{$search}%")
                  ->orWhere('donor_phone', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%");
            });
        }

        $donations = $query->paginate(20)->withQueryString();

        return view('admin.events.donations', compact('event', 'donations'));
    }

    /**
     * Update donation verification status
     */
    public function updateDonationStatus(Request $request, $id)
    {
        $donation = EventDonation::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,verified,rejected',
            'notes' => 'nullable|string',
        ]);

        $donation->status = $validated['status'];
        $donation->notes = $validated['notes'] ?? $donation->notes;

        if ($validated['status'] === 'verified') {
            $donation->verified_by = auth()->user()->name;
            $donation->verified_at = now();
        }

        $donation->save();

        return back()->with('success', "মানি রিসিট {$donation->receipt_no} এর স্ট্যাটাস '{$donation->status_badge['label_bn']}' এ আপডেট করা হয়েছে।");
    }

    /**
     * Download all donations of an event as a CSV file (opens in Excel)
     */
    public function exportDonations($id)
    {
        $event = Event::findOrFail($id);
        $donations = $event->donations()->oldest()->get();
        $filename = 'donations-' . $event->slug . '-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($donations, $event) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Bangla correctly
            fputcsv($out, ['Receipt No', 'Date', 'Donor Name', 'Phone', 'Member ID', 'Amount', 'Method', 'TrxID', 'Sender No', 'Status', 'Verified By', 'Notes']);
            foreach ($donations as $d) {
                fputcsv($out, [
                    $d->receipt_no,
                    $d->created_at->format('Y-m-d h:i A'),
                    $d->donor_name,
                    $d->donor_phone,
                    $d->member_id,
                    $d->amount,
                    strtoupper($d->payment_method),
                    $d->transaction_id,
                    $d->sender_number,
                    $d->status,
                    $d->verified_by,
                    $d->notes,
                ]);
            }
            $verified = $donations->where('status', 'verified')->sum('amount');
            fputcsv($out, []);
            fputcsv($out, ['', '', 'Total Verified', '', '', $verified]);
            fputcsv($out, ['', '', 'Target', '', '', $event->target_fund]);
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Admin records a cash / hand-collected donation (auto-verified)
     */
    public function storeCashDonation(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'donor_name' => 'required|string|max:191',
            'donor_phone' => 'required|string|max:20',
            'member_id' => 'nullable|string|max:50',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $receiptNo = EventDonation::nextReceiptNo();

        EventDonation::create([
            'receipt_no' => $receiptNo,
            'event_id' => $event->id,
            'member_id' => $validated['member_id'] ?? null,
            'donor_name' => $validated['donor_name'],
            'donor_phone' => $validated['donor_phone'],
            'amount' => $validated['amount'],
            'payment_method' => 'cash',
            'transaction_id' => 'CASH-' . $receiptNo,
            'notes' => $validated['notes'] ?? null,
            'status' => 'verified',
            'verified_by' => auth()->user()->name,
            'verified_at' => now(),
        ]);

        return back()->with('success', "নগদ অনুদান সংরক্ষিত হয়েছে। মানি রিসিট নং: {$receiptNo}");
    }

    /**
     * Event accounts: collection vs cost, with expense list
     */
    public function accounts($id)
    {
        $event = Event::findOrFail($id);
        $expenses = $event->expenses()->orderBy('expense_date')->orderBy('id')->get();

        $byMethod = $event->donations()->where('status', 'verified')
            ->selectRaw('payment_method, SUM(amount) as total, COUNT(*) as cnt')
            ->groupBy('payment_method')->get();

        $byCategory = $expenses->groupBy('category')->map->sum('amount')->sortDesc();

        return view('admin.events.accounts', compact('event', 'expenses', 'byMethod', 'byCategory'));
    }

    /** Full event report PDF: details, participants, income (fees, donations, sponsors), costs and balance. */
    public function reportPdf(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $short = $request->boolean('short');

        $verified = $event->donations()->where('status', 'verified');
        $feeIncome = (float) (clone $verified)->whereNotNull('participant_id')->sum('amount');
        $donationIncome = (float) (clone $verified)->whereNull('participant_id')->sum('amount');
        $byMethod = (clone $verified)->selectRaw('payment_method, SUM(amount) as total, COUNT(*) as cnt')->groupBy('payment_method')->get();
        $donations = $short ? collect() : (clone $verified)->whereNull('participant_id')->orderBy('created_at')->get();
        $pending = $event->donations()->where('status', 'pending')->get();

        $sponsors = $event->sponsors()->orderByRaw("CASE WHEN payment_status = 'received' THEN 0 ELSE 1 END")->orderByDesc('amount')->get();
        $expenses = $event->expenses()->orderBy('expense_date')->orderBy('id')->get();
        $byCategory = $expenses->groupBy('category')->map->sum('amount')->sortDesc();

        $participants = $event->participants()->with(['member', 'broughtBy'])
            ->withSum(['payments as paid_sum' => fn ($p) => $p->where('status', 'verified')], 'amount')
            ->orderByRaw("CASE WHEN type = 'member' THEN 0 ELSE 1 END")->orderBy('id')->get();

        $income = $feeIncome + $donationIncome + $event->sponsor_fund;
        $cost = (float) $expenses->sum('amount');

        $title = $event->title_bn . ' — ' . ($short ? 'সংক্ষিপ্ত রিপোর্ট' : 'ইভেন্ট রিপোর্ট');

        return \App\Support\BanglaPdf::download('admin.events.report-pdf', compact(
            'event', 'short', 'feeIncome', 'donationIncome', 'byMethod', 'donations', 'pending',
            'sponsors', 'expenses', 'byCategory', 'participants', 'income', 'cost'
        ), $title, 'event-report.pdf');
    }

    /**
     * Add a cost / expense to an event
     */
    public function storeExpense(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'category' => 'required|in:' . implode(',', array_keys(\App\Models\EventExpense::CATEGORIES)),
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'paid_to' => 'nullable|string|max:191',
            'notes' => 'nullable|string|max:500',
            'voucher' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ], [
            'title.required' => 'খরচের বিবরণ লিখুন।',
            'amount.required' => 'টাকার পরিমাণ লিখুন।',
        ]);

        $path = $request->hasFile('voucher')
            ? $request->file('voucher')->store('events/vouchers', 'public')
            : null;

        $event->expenses()->create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'paid_to' => $validated['paid_to'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'voucher_path' => $path,
            'added_by' => auth()->user()->name,
        ]);

        return back()->with('success', 'খরচ যোগ করা হয়েছে: ' . $validated['title'] . ' — ৳ ' . number_format($validated['amount'], 0));
    }

    /**
     * Delete an expense (admins only, not verifiers)
     */
    public function destroyExpense($expenseId)
    {
        $u = auth()->user();
        abort_unless($u->isAdmin() || $u->isSuperAdmin(), 403);

        $expense = \App\Models\EventExpense::findOrFail($expenseId);
        if ($expense->voucher_path) {
            Storage::disk('public')->delete($expense->voucher_path);
        }
        $expense->delete();

        return back()->with('success', 'খরচটি মুছে ফেলা হয়েছে।');
    }

    /**
     * Download full collection & cost statement as CSV (Excel)
     */
    public function exportAccounts($id)
    {
        $event = Event::findOrFail($id);
        $donations = $event->donations()->where('status', 'verified')->oldest()->get();
        $expenses = $event->expenses()->orderBy('expense_date')->get();
        $sponsors = $event->sponsors()->where('payment_status', 'received')->get();

        return response()->streamDownload(function () use ($event, $donations, $expenses, $sponsors) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Event', $event->title_bn, $event->event_date->format('Y-m-d')]);
            fputcsv($out, []);
            fputcsv($out, ['COLLECTION (verified)']);
            fputcsv($out, ['Date', 'Receipt No', 'Donor', 'Method', 'Amount']);
            foreach ($donations as $d) {
                fputcsv($out, [$d->created_at->format('Y-m-d'), $d->receipt_no, $d->donor_name, strtoupper($d->payment_method), $d->amount]);
            }
            fputcsv($out, ['', '', '', 'Total Donations', $donations->sum('amount')]);
            fputcsv($out, []);
            fputcsv($out, ['SPONSORSHIP (received)']);
            fputcsv($out, ['Date', 'Tier', 'Sponsor', 'In-kind', 'Amount']);
            foreach ($sponsors as $sp) {
                fputcsv($out, [optional($sp->received_date)->format('Y-m-d'), $sp->tier_label, $sp->name, $sp->in_kind, $sp->amount]);
            }
            fputcsv($out, ['', '', '', 'Total Sponsorship', $sponsors->sum('amount')]);
            fputcsv($out, ['', '', '', 'TOTAL INCOME', $donations->sum('amount') + $sponsors->sum('amount')]);
            fputcsv($out, []);
            fputcsv($out, ['COST / EXPENSES']);
            fputcsv($out, ['Date', 'Category', 'Description', 'Paid To', 'Amount']);
            foreach ($expenses as $e) {
                fputcsv($out, [$e->expense_date->format('Y-m-d'), $e->category_label, $e->title, $e->paid_to, $e->amount]);
            }
            fputcsv($out, ['', '', '', 'Total Cost', $expenses->sum('amount')]);
            fputcsv($out, []);
            fputcsv($out, ['', '', '', 'BALANCE', $donations->sum('amount') + $sponsors->sum('amount') - $expenses->sum('amount')]);
            fclose($out);
        }, 'accounts-' . $event->slug . '-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Sponsors of an event
     */
    public function sponsors($id)
    {
        $event = Event::findOrFail($id);
        $sponsors = $event->sponsors()->get()
            ->sortBy(fn ($s) => [\App\Models\EventSponsor::tierRank($s->tier), $s->sort_order, $s->id]);

        $editing = request('edit') ? $event->sponsors()->find(request('edit')) : null;

        return view('admin.events.sponsors', compact('event', 'sponsors', 'editing'));
    }

    protected function sponsorRules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'tier' => 'required|in:' . implode(',', array_keys(\App\Models\EventSponsor::TIERS)),
            'amount' => 'nullable|numeric|min:0',
            'in_kind' => 'nullable|string|max:191',
            'payment_status' => 'required|in:promised,received',
            'received_date' => 'nullable|date',
            'contact_person' => 'nullable|string|max:191',
            'contact_phone' => 'nullable|string|max:30',
            'website' => 'nullable|url|max:191',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'notes' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function storeSponsor(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $v = $request->validate($this->sponsorRules(), ['name.required' => 'স্পন্সরের নাম লিখুন।']);

        $event->sponsors()->create([
            'name' => $v['name'],
            'tier' => $v['tier'],
            'amount' => $v['amount'] ?? 0,
            'in_kind' => $v['in_kind'] ?? null,
            'payment_status' => $v['payment_status'],
            'received_date' => $v['payment_status'] === 'received' ? ($v['received_date'] ?? now()->toDateString()) : null,
            'contact_person' => $v['contact_person'] ?? null,
            'contact_phone' => $v['contact_phone'] ?? null,
            'website' => $v['website'] ?? null,
            'sort_order' => $v['sort_order'] ?? 0,
            'notes' => $v['notes'] ?? null,
            'show_public' => $request->has('show_public'),
            'logo_path' => $request->hasFile('logo') ? $request->file('logo')->store('events/sponsors', 'public') : null,
            'added_by' => auth()->user()->name,
        ]);

        return back()->with('success', "স্পন্সর যোগ করা হয়েছে: {$v['name']}");
    }

    public function updateSponsor(Request $request, $sponsorId)
    {
        $sponsor = \App\Models\EventSponsor::findOrFail($sponsorId);
        $v = $request->validate($this->sponsorRules());

        if ($request->hasFile('logo')) {
            if ($sponsor->logo_path) {
                Storage::disk('public')->delete($sponsor->logo_path);
            }
            $sponsor->logo_path = $request->file('logo')->store('events/sponsors', 'public');
        }

        $sponsor->fill([
            'name' => $v['name'],
            'tier' => $v['tier'],
            'amount' => $v['amount'] ?? 0,
            'in_kind' => $v['in_kind'] ?? null,
            'payment_status' => $v['payment_status'],
            'received_date' => $v['payment_status'] === 'received' ? ($v['received_date'] ?? $sponsor->received_date ?? now()->toDateString()) : null,
            'contact_person' => $v['contact_person'] ?? null,
            'contact_phone' => $v['contact_phone'] ?? null,
            'website' => $v['website'] ?? null,
            'sort_order' => $v['sort_order'] ?? 0,
            'notes' => $v['notes'] ?? null,
            'show_public' => $request->has('show_public'),
        ])->save();

        return redirect()->route('admin.events.sponsors', $sponsor->event_id)->with('success', 'স্পন্সরের তথ্য আপডেট হয়েছে।');
    }

    public function destroySponsor($sponsorId)
    {
        $u = auth()->user();
        abort_unless($u->isAdmin() || $u->isSuperAdmin(), 403);

        $sponsor = \App\Models\EventSponsor::findOrFail($sponsorId);
        if ($sponsor->logo_path) {
            Storage::disk('public')->delete($sponsor->logo_path);
        }
        $sponsor->delete();

        return back()->with('success', 'স্পন্সর মুছে ফেলা হয়েছে।');
    }
}
