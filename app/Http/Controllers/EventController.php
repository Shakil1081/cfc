<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDonation;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Public list of published events
     */
    public function index()
    {
        $type = array_key_exists((string) request('type'), Event::TYPES) ? request('type') : null;

        $upcomingEvents = Event::where('is_published', true)
            ->when($type, fn ($q) => $q->where('event_type', $type))
            ->whereIn('status', ['upcoming', 'active'])
            ->notEnded() // hidden after its end date
            ->orderBy('event_date', 'asc')
            ->get();

        $completedEvents = Event::where('is_published', true)
            ->when($type, fn ($q) => $q->where('event_type', $type))
            ->where('status', 'completed')
            ->orderBy('event_date', 'desc')
            ->take(6)
            ->get();

        $totalFundsCollected = EventDonation::where('status', 'verified')->sum('amount')
            + \App\Models\EventSponsor::where('payment_status', 'received')->sum('amount');
        $totalContributors = EventDonation::where('status', 'verified')->count();

        return view('public.events.index', compact('upcomingEvents', 'completedEvents', 'totalFundsCollected', 'totalContributors'));
    }

    /**
     * Show single event details and donation form
     */
    public function show($slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $recentDonations = $event->donations()
            ->where('status', 'verified')
            ->whereNull('participant_id') // participation fees are not shown as public donations
            ->latest()
            ->take(12)
            ->get();

        $sponsors = $event->sponsors()->where('show_public', true)->get()
            ->sortBy(fn ($s) => [\App\Models\EventSponsor::tierRank($s->tier), $s->sort_order, $s->id])
            ->groupBy('tier');

        return view('public.events.show', compact('event', 'recentDonations', 'sponsors'));
    }

    /**
     * Process online event donation/contribution submission
     */
    public function donate(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Free events take no donations
        abort_if($event->is_free || $event->details_pending || $event->has_ended, 404);

        $validated = $request->validate([
            'member_id' => 'nullable|string|max:50',
            'donor_name' => 'required|string|max:191',
            'donor_phone' => 'required|string|max:20',
            'donor_email' => 'nullable|email|max:191',
            'amount' => 'required|numeric|min:' . ($event->min_donation ?? 50),
            'payment_method' => 'required|string|in:bkash,nagad,rocket,bank,cash',
            'transaction_id' => 'required|string|max:100',
            'sender_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500',
        ], [
            'donor_name.required' => 'আপনার নাম প্রদান করুন।',
            'donor_phone.required' => 'মোবাইল নম্বর আবশ্যক।',
            'amount.required' => 'অনুদানের পরিমাণ লিখুন।',
            'amount.min' => "সর্বনিম্ন অনুদানের পরিমাণ ৳ " . number_format($event->min_donation ?? 50, 0),
            'transaction_id.required' => 'পেমেন্টের ট্রানজেকশন আইডি (TrxID) লিখুন।',
        ]);

        // Block reuse of the same transaction ID (unless the earlier one was rejected)
        $trx = strtoupper(trim($validated['transaction_id']));
        if (EventDonation::where('transaction_id', $trx)->where('status', '!=', 'rejected')->exists()) {
            return back()->withInput()->withErrors([
                'transaction_id' => 'এই ট্রানজেকশন আইডি (TrxID) দিয়ে ইতোমধ্যে একটি অনুদান জমা হয়েছে। সঠিক TrxID দিন।',
            ]);
        }

        $receiptNo = EventDonation::nextReceiptNo();

        $donation = EventDonation::create([
            'receipt_no' => $receiptNo,
            'event_id' => $event->id,
            'member_id' => $validated['member_id'] ?? null,
            'donor_name' => $validated['donor_name'],
            'donor_phone' => $validated['donor_phone'],
            'donor_email' => $validated['donor_email'] ?? null,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $trx,
            'sender_number' => $validated['sender_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('events.receipt', $donation->receipt_no)
            ->with('success', "তহবিল অনুদান সফলভাবে সাবমিট হয়েছে! আপনার মানি রিসিট নং: {$donation->receipt_no}। অ্যাডমিন কর্তৃক যাচাইয়ের পর এটি অনুমোদিত হবে।");
    }

    /**
     * View and print digital money receipt
     */
    public function receipt($receipt_no)
    {
        $donation = EventDonation::with('event')
            ->where('receipt_no', $receipt_no)
            ->firstOrFail();

        $u = auth()->user();
        $canSeeFull = $u && ($u->isAdmin() || $u->isSuperAdmin() || $u->hasRole('verifier'));

        return view('public.events.receipt', compact('donation', 'canSeeFull'));
    }
}
