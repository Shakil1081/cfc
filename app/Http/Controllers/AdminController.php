<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Admin Dashboard with overview statistics.
     */
    public function dashboard()
    {
        $stats = [
            'total' => Member::count(),
            'pending' => Member::where('status', 'pending')->count(),
            'verified' => Member::where('status', 'verified')->count(),
            'id_issued' => Member::where('status', 'id_card_issued')->count(),
            'rejected' => Member::where('status', 'rejected')->count(),
            'total_funds' => (float)(Member::sum('paid_amount') ?? 0),
            
            // Shift Breakdown
            'morning_count' => Member::where('shift', 'morning')->count(),
            'night_count' => Member::where('shift', 'night')->count(),
            'ladies_count' => Member::where('shift', 'ladies')->count(),
            'evening_count' => Member::where('shift', 'evening')->count(),
        ];

        $recentMembers = Member::latest()->take(8)->get();
        $pendingMembers = Member::where('status', 'pending')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMembers', 'pendingMembers'));
    }

    /**
     * Searchable & filterable member list.
     */
    /** The member list with the search / filters of the members page applied (used by the list and its PDF). */
    protected function filteredMembers(Request $request)
    {
        $query = Member::query();

        // Search Keyword (Name, Form ID, Member ID, Phone, NID)
        if ($request->filled('search')) {
            $search = search_term($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name_bn', 'like', "%{$search}%")
                  ->orWhere('name_en', 'like', "%{$search}%")
                  ->orWhere('form_id', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('nid_passport', 'like', "%{$search}%");
            });
        }

        // Filter by Shift
        if ($request->filled('shift')) {
            $query->where('shift', $request->input('shift'));
        }

        // Today's birthdays
        if ($request->input('birthday') === 'today') {
            $query->whereNotNull('dob')->whereMonth('dob', now('Asia/Dhaka')->month)->whereDay('dob', now('Asia/Dhaka')->day);
        } elseif ($request->input('birthday') === 'tomorrow') {
            $t = now('Asia/Dhaka')->addDay();
            $query->whereNotNull('dob')->whereMonth('dob', $t->month)->whereDay('dob', $t->day);
        } elseif ($request->input('birthday') === 'upcoming') {
            $query->birthdayWithin(7, 1); // next 7 days, from tomorrow
        }

        // Recent registrations (Bangladesh time): today, yesterday, last 7 / 30 days
        if ($since = self::joinedSince($request->input('joined'))) {
            [$from, $to] = $since;
            $query->where('created_at', '>=', $from);
            if ($to) {
                $query->where('created_at', '<', $to);
            }
        }

        // Filter by Activity (running, badminton, ...)
        if (array_key_exists((string) $request->input('activity'), Member::ACTIVITIES)) {
            $query->whereJsonContains('activities', $request->input('activity'));
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by Blood Group
        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->input('blood_group'));
        }

        return $query;
    }

    public const JOINED = ['today' => 'আজ', 'yesterday' => 'গতকাল', '7' => 'গত ৭ দিন', '30' => 'গত ৩০ দিন'];

    /** [from, to|null] in UTC for a "joined" filter key, or null. */
    protected static function joinedSince($key): ?array
    {
        $today = now('Asia/Dhaka')->startOfDay();
        return match ((string) $key) {
            'today' => [$today->copy()->utc(), null],
            'yesterday' => [$today->copy()->subDay()->utc(), $today->copy()->utc()],
            '7' => [$today->copy()->subDays(6)->utc(), null],
            '30' => [$today->copy()->subDays(29)->utc(), null],
            default => null,
        };
    }

    /**
     * Printable / PDF list of the members on the current filter: photo, ID, name, mobile and an empty remark column.
     */
    /** Columns the member-list PDF can show: key => [heading, kind]; 'blank' columns are empty for writing by hand. */
    public const LIST_PDF_COLUMNS = [
        'sl' => ['ক্রম', 'data'], 'ph' => ['ছবি', 'data'], 'nm' => ['নাম ও আইডি', 'data'], 'mo' => ['মোবাইল', 'data'],
        'sh' => ['শিফট', 'data'], 'bl' => ['রক্ত', 'data'], 'ts' => ['টি-শার্ট', 'data'], 'gn' => ['লিঙ্গ', 'data'],
        'dob' => ['জন্ম তারিখ', 'data'], 'em' => ['জরুরী নম্বর', 'data'], 'ad' => ['ঠিকানা', 'data'], 'st' => ['স্ট্যাটাস', 'data'],
        'food' => ['খাবার', 'blank'], 'att' => ['উপস্থিতি', 'blank'], 'pay' => ['জমার পরিমাণ', 'blank'],
        'tsg' => ['টি-শার্ট গ্রহণ', 'blank'], 'sig' => ['স্বাক্ষর', 'blank'], 'rm' => ['মন্তব্য', 'blank'],
    ];

    /** Members for the list PDF (current filters): committee members first (by their rank), then by member ID. */
    protected function listPdfData(Request $request): array
    {
        $query = $this->filteredMembers($request);
        $members = $query->limit(3000)->get();

        // Active committee posts: member id => [best rank, designation(s)]
        $posts = rescue(fn () => \App\Models\CommitteeMember::query()
            ->whereIn('member_id', $members->pluck('id'))
            ->whereHas('committee', fn ($c) => $c->where('is_active', true))
            ->orderBy('rank_order')->get(['member_id', 'designation_bn', 'rank_order'])
            ->groupBy('member_id')
            ->map(fn ($rows) => ['rank' => (int) $rows->min('rank_order'), 'designation' => $rows->pluck('designation_bn')->unique()->implode(', ')]),
            collect(), false);

        // People left out on the PDF page
        $exclude = array_map('intval', (array) $request->input('exclude', []));
        if ($exclude) {
            $members = $members->reject(fn ($m) => in_array($m->id, $exclude, true));
        }

        if ($request->input('birthday') === 'upcoming') {
            $members = $members->sortBy(fn ($m) => [$m->days_to_birthday, $m->name_bn])->values();
        } else {
            $members = $members->sortBy(fn ($m) => [
                isset($posts[$m->id]) ? 0 : 1,                // committee first
                $posts[$m->id]['rank'] ?? 0,                  // by post rank
                $m->member_id ? 0 : 1,                        // then members with a member ID
                (string) ($m->member_id ?: $m->form_id),
            ])->values();
        }

        // What the list is filtered by, printed under the title
        $parts = [];
        if ($request->filled('search')) $parts[] = 'খোঁজ: ' . $request->input('search');
        if (isset(self::JOINED[(string) $request->input('joined')])) $parts[] = 'নিবন্ধন: ' . self::JOINED[(string) $request->input('joined')];
        if ($request->filled('shift')) $parts[] = 'শিফট: ' . (Member::SHIFTS[$request->input('shift')] ?? $request->input('shift'));
        if ($request->filled('activity')) $parts[] = 'কার্যক্রম: ' . (Member::ACTIVITIES[$request->input('activity')] ?? $request->input('activity'));
        if ($request->filled('status')) $parts[] = 'স্ট্যাটাস: ' . $request->input('status');
        if ($request->filled('blood_group')) $parts[] = 'রক্ত: ' . $request->input('blood_group');
        if ($request->filled('birthday')) $parts[] = ['today' => 'আজকের জন্মদিন', 'tomorrow' => 'আগামীকাল জন্মদিন', 'upcoming' => 'আসন্ন জন্মদিন (৭ দিন)'][$request->input('birthday')] ?? '';

        // People added by hand on the PDF page (guests etc.): "name|phone|note", shown after the members
        $extra = collect((array) $request->input('extra', []))->values()->take(200)->map(function ($line, $i) {
            [$name, $phone, $note] = array_pad(explode('|', (string) $line, 3), 3, '');
            $name = mb_substr(trim(strip_tags($name)), 0, 60);
            if ($name === '') {
                return null;
            }
            $m = new Member();
            $m->forceFill([
                'name_bn' => $name,
                'phone' => mb_substr(preg_replace('/[^0-9+]/', '', $phone), 0, 20) ?: null,
            ]);
            $m->setAttribute('extra_note', mb_substr(trim(strip_tags($note)), 0, 30) ?: 'অতিথি');
            $m->setAttribute('is_extra', true);
            $m->setAttribute('list_key', 'x' . $i);

            return $m;
        })->filter()->values();
        if ($extra->isNotEmpty()) {
            $members = $members->concat($extra)->values();
        }

        // Order set by dragging on the PDF page: "12.5.x0" (member ids, x0 = first added person). Anyone not named follows in the usual order.
        $order = $request->input('order');
        if (is_string($order) && $order !== '') {
            $place = array_flip(array_values(array_unique(explode('.', $order))));
            $members = $members->sortBy(fn ($m) => $place[$m->list_key ?? (string) $m->id] ?? PHP_INT_MAX)->values();
        }

        return ['members' => $members, 'posts' => $posts, 'filterText' => implode(' • ', array_filter($parts))];
    }

    /** Member list PDF: choose columns on screen (preview). Super admin only. */
    public function membersPdf(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন সদস্য তালিকা ডাউনলোড করতে পারেন।');

        return view('admin.members.pdf', $this->listPdfData($request) + ['columns' => self::LIST_PDF_COLUMNS]);
    }

    /** The real PDF file, made on the server with mPDF and a Bangla font (correct যুক্তাক্ষর). Super admin only. */
    public function membersPdfDownload(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন সদস্য তালিকা ডাউনলোড করতে পারেন।');

        // Why the list is taken: required, printed on the PDF and kept in the security log
        $purpose = $request->input('purpose');
        $purpose = is_string($purpose) ? mb_substr(trim(preg_replace('/\s+/u', ' ', strip_tags($purpose)) ?? ''), 0, 100) : '';
        if ($purpose === '') {
            return redirect()->route('admin.members.pdf', $request->only(['search', 'shift', 'activity', 'status', 'blood_group', 'birthday', 'joined']))
                ->with('error', 'আগে উদ্দেশ্য লিখুন, তারপর পিডিএফ ডাউনলোড করুন।');
        }

        // Columns come in the order chosen on the page; "custom0", "custom1"... point at custom[0], custom[1]...
        $asked = array_values(array_unique(array_filter((array) $request->input('cols', []), 'is_string')));
        $cols = array_values(array_intersect($asked, array_keys(self::LIST_PDF_COLUMNS)));
        if (!$cols) {
            $cols = ['sl', 'ph', 'nm', 'mo', 'rm'];
            $asked = $cols;
        }
        $custom = collect((array) $request->input('custom', []))
            ->map(fn ($c) => mb_substr(trim(strip_tags((string) $c)), 0, 30))->filter()->take(8)->all();
        $customKeys = array_map(fn ($i) => 'custom' . $i, array_keys($custom));
        $order = array_values(array_intersect($asked, array_merge($cols, $customKeys)));
        $order = array_merge($order, array_values(array_diff($customKeys, $order)));
        $title = mb_substr(trim(strip_tags((string) $request->input('title'))), 0, 80) ?: 'সদস্য তালিকা ও আবেদনসমূহ';
        $landscape = $request->boolean('land');

        // Name and ID are ticked separately but share one column
        $nameShow = in_array($request->input('nm_show'), ['name', 'id'], true) ? $request->input('nm_show') : 'both';
        $columns = self::LIST_PDF_COLUMNS;
        $columns['nm'][0] = ['name' => 'নাম', 'id' => 'আইডি', 'both' => $columns['nm'][0]][$nameShow];

        $data = $this->listPdfData($request) + [
            'columns' => $columns, 'nameShow' => $nameShow, 'cols' => $cols, 'order' => $order, 'custom' => $custom, 'title' => $title, 'landscape' => $landscape, 'purpose' => $purpose,
        ];
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');
        $tmp = storage_path('app/mpdf');
        if (!is_dir($tmp)) {
            @mkdir($tmp, 0775, true);
        }
        $defaults = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDefaults = (new \Mpdf\Config\FontVariables())->getDefaults();

        // Built twice: the first pass counts the pages, so "পৃষ্ঠা ১ / ৩" can be printed fully in Bangla digits
        $build = function (?int $total) use ($data, $landscape, $tmp, $defaults, $fontDefaults, $title) {
            $html = view('admin.members.pdf-mpdf', $data)->render();
            $html = strtr($html, [
                '{PAGENO} / {nbpg}' => '{PAGENO} / ' . ($total ? bn_num($total) : '{nbpg}'),
            ]);
            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => $landscape ? 'A4-L' : 'A4',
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
            $mpdf->SetAuthor(setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব'));
            $mpdf->SetCreator(setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব'));
            // page numbers ({PAGENO}) in Bangla digits from page 1
            $mpdf->PageNumSubstitutions[] = ['from' => 1, 'reset' => 1, 'type' => 'bengali', 'suppress' => 'off'];
            $mpdf->WriteHTML($html);

            return $mpdf;
        };
        $first = $build(null);
        $mpdf = $build(count($first->pages));

        \App\Support\SecurityLog::write('member list PDF downloaded', ['purpose' => $purpose, 'members' => $data['members']->count()], $request);

        $file = preg_replace('/[\\\\\/:*?"<>|]+/u', '-', $title) . '-' . now('Asia/Dhaka')->format('Y-m-d') . '.pdf';

        return response($mpdf->Output('', \Mpdf\Output\Destination::STRING_RETURN), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"member-list.pdf\"; filename*=UTF-8''" . rawurlencode($file),
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function members(Request $request)
    {
        $query = $this->filteredMembers($request);

        if ($request->input('birthday') === 'upcoming') {
            // nearest birthday first (a short list, so it is sorted here)
            $all = $query->get()->sortBy(fn ($m) => [$m->days_to_birthday, $m->name_bn])->values();
            $page = \Illuminate\Pagination\Paginator::resolveCurrentPage();
            $members = new \Illuminate\Pagination\LengthAwarePaginator($all->forPage($page, 15)->values(), $all->count(), 15, $page,
                ['path' => $request->url(), 'query' => $request->query()]);
        } else {
            $members = (self::joinedSince($request->input('joined')) ? $query->latest() : $query->committeeFirst()->latest())
                ->paginate(15)->withQueryString();
        }

        // Members approved today, for the one-tap WhatsApp group post
        $approvedToday = Member::whereIn('status', ['verified', 'id_card_issued'])
            ->whereDate('approved_at', today())->orderBy('approved_at')->get();

        $birthdaysToday = Member::whereNotNull('dob')->whereMonth('dob', now('Asia/Dhaka')->month)->whereDay('dob', now('Asia/Dhaka')->day)
            ->orderBy('name_bn')->get(['id', 'name_bn', 'name_en', 'member_id', 'form_id', 'dob', 'status', 'photo_path']);

        $tm = now('Asia/Dhaka')->addDay();
        $birthdaysTomorrow = Member::whereNotNull('dob')->whereMonth('dob', $tm->month)->whereDay('dob', $tm->day)->count();
        $birthdaysUpcoming = Member::birthdayWithin(7, 1)->count();
        $newThisWeek = Member::where('created_at', '>=', self::joinedSince('7')[0])->count();
        $newToday = Member::where('created_at', '>=', self::joinedSince('today')[0])->count();

        return view('admin.members.index', compact('members', 'approvedToday', 'birthdaysToday', 'birthdaysTomorrow', 'birthdaysUpcoming', 'newThisWeek', 'newToday'));
    }

    /**
     * Show member details.
     */
    public function show($id)
    {
        $member = Member::findByAdminKey($id);
        return view('admin.members.show', compact('member'));
    }

    /**
     * Edit member form.
     */
    public function edit($id)
    {
        $member = Member::findByAdminKey($id);
        return view('admin.members.edit', compact('member'));
    }

    /**
     * Update member information.
     */
    public function update(Request $request, $id)
    {
        $member = Member::findByAdminKey($id);

        $request->merge([
            'phone' => \App\Services\SmsService::localNumber($request->input('phone')),
            'emergency_contact_phone' => \App\Services\SmsService::localNumber($request->input('emergency_contact_phone')),
        ]);

        $validated = $request->validate([
            'name_bn' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
            'father_husband_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'blood_group' => 'nullable|string|max:10',
            'tshirt_size' => 'nullable|in:XS,S,M,L,XL,XXL,XXXL',
            'gender' => 'nullable|in:male,female,other',
            'religion' => 'nullable|in:islam,hinduism,buddhism,christianity,other',
            'show_in_directory' => 'nullable|boolean',
            'nid_passport' => 'nullable|string|max:50',
            'occupation' => 'nullable|string|max:255',
            'present_address' => 'required|string',
            'permanent_address' => 'nullable|string',
            'phone' => 'required|string|max:20',
            'email' => [
                'nullable', 'email', 'max:255',
                // Must not belong to another login account (e.g. an admin's)
                \Illuminate\Validation\Rule::unique('users', 'email')->ignore($member->user_id),
            ],
            'emergency_contact_person' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:100',
            'height' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'fitness_experience' => 'nullable|string|max:255',
            'has_medical_issue' => 'nullable|boolean',
            'medical_issue_details' => 'nullable|string',
            'shift' => 'required|in:morning,ladies,evening,night',
            'activities' => 'nullable|array',
            'activities.*' => 'in:running,morning_exercise,badminton,entertainment',
            'membership_fee' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'paid_amount_words' => 'nullable|string|max:255',
            'status' => 'required|in:pending,verified,id_card_issued,rejected',
            'member_id' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-]+$/', \Illuminate\Validation\Rule::unique('members', 'member_id')->ignore($member->id)],
            'receipt_no' => 'nullable|string|max:50',
            'approved_by' => 'nullable|string|max:255',
            'admin_notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'email.unique' => 'এই ই-মেইল অন্য একটি অ্যাকাউন্টে (যেমন অ্যাডমিন) ব্যবহৃত হচ্ছে। সদস্যের নিজের ই-মেইল দিন অথবা খালি রাখুন।',
        ]);

        if ($request->hasFile('photo')) {
            if ($member->photo_path) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $validated['photo_path'] = \App\Services\ImageCompressor::store($request->file('photo'), 'members/photos');
            @chmod(storage_path('app/public/' . $validated['photo_path']), 0644);
            @chmod(storage_path('app/public/members/photos'), 0755);
            @chmod(storage_path('app/public/members'), 0755);
            @chmod(storage_path('app/public'), 0755);
        }

        // Auto-assign member ID if verified / ID issued and not set
        if (in_array($validated['status'], ['verified', 'id_card_issued']) && empty($validated['member_id']) && empty($member->member_id)) {
            $validated['member_id'] = 'CFC-PERM-' . str_pad($member->id + 1000, 4, '0', STR_PAD_LEFT);
            $validated['approved_at'] = now();
            $validated['approved_by'] = $validated['approved_by'] ?? auth()->user()->name;
        }

        $validated['activities'] = array_values($request->input('activities', []));
        $member->update($validated);

        // Sync linked User account status and optional password
        if ($member->user) {
            $userUpdates = [
                'name' => $validated['name_en'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? $member->user->email,
                'is_active' => in_array($validated['status'], ['verified', 'id_card_issued']),
            ];
            if ($request->filled('password')) {
                $request->validate(['password' => 'string|min:6']);
                $userUpdates['password'] = Hash::make($request->input('password'));
            }
            $member->user->update($userUpdates);
        }

        return redirect()->route('admin.members.show', $member->admin_key)
            ->with('success', 'সদস্য তথ্য সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Dedicated Member Verification & Payment Approval Action.
     */
    public function verifyMember(Request $request, $id)
    {
        $member = Member::findByAdminKey($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,verified,id_card_issued,rejected',
            'membership_fee' => 'nullable|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'paid_amount_words' => 'nullable|string|max:255',
            'receipt_no' => 'nullable|string|max:50',
            'approved_by' => 'required|string|max:255',
            'admin_notes' => 'nullable|string|max:1000',
            'password' => 'nullable|string|min:6',
        ], [
            'paid_amount.required' => 'প্রদানকৃত অর্থের পরিমাণ লিখুন (বিনামূল্যে হলে ০)।',
            'paid_amount.numeric' => 'প্রদানকৃত অর্থ শুধু সংখ্যায় লিখুন।',
            'approved_by.required' => 'অনুমোদনকারীর নাম লিখুন।',
            'password.min' => 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।',
        ]);

        // Auto-generate Member ID if moving to verified / id_card_issued and doesn't exist
        $memberId = $member->member_id;
        if (in_array($validated['status'], ['verified', 'id_card_issued']) && empty($memberId)) {
            $memberId = 'CFC-PERM-' . str_pad($member->id + 1000, 4, '0', STR_PAD_LEFT);
        }

        // Auto receipt number if empty and payment is made
        $receiptNo = $validated['receipt_no'];
        if (empty($receiptNo) && $validated['paid_amount'] > 0) {
            $receiptNo = 'REC-' . date('Y') . '-' . str_pad($member->id + 100, 4, '0', STR_PAD_LEFT);
        }

        $member->update([
            'status' => $validated['status'],
            'membership_fee' => $validated['membership_fee'] ?? $member->membership_fee,
            'member_id' => $memberId,
            'paid_amount' => $validated['paid_amount'],
            'paid_amount_words' => $validated['paid_amount'] > 0 ? ($validated['paid_amount_words'] ?? null) : null,
            'receipt_no' => $receiptNo,
            'approved_by' => $validated['approved_by'],
            'approved_at' => now(),
            'admin_notes' => $validated['admin_notes'],
        ]);

        // Activate User Account and optionally set password upon verification
        if ($member->user) {
            $userUpdates = [
                'is_active' => in_array($validated['status'], ['verified', 'id_card_issued']),
            ];
            if (!empty($validated['password'])) {
                $userUpdates['password'] = Hash::make($validated['password']);
            }
            $member->user->update($userUpdates);
        }

        return redirect()->route('admin.members.show', $member->admin_key)
            ->with('success', "সদস্যপদ সফলভাবে যাচাই ও অনুমোদন করা হয়েছে! (মেম্বার আইডি: {$member->member_id})");
    }

    /**
     * Quick status update action from member list.
     */
    public function updateStatus(Request $request, $id)
    {
        $member = Member::findByAdminKey($id);
        $status = $request->input('status');

        if (!in_array($status, ['pending', 'verified', 'id_card_issued', 'rejected'])) {
            return back()->with('error', 'অবৈধ স্ট্যাটাস নির্বাচন করা হয়েছে!');
        }

        $updates = ['status' => $status];

        if (in_array($status, ['verified', 'id_card_issued']) && empty($member->member_id)) {
            $updates['member_id'] = 'CFC-PERM-' . str_pad($member->id + 1000, 4, '0', STR_PAD_LEFT);
            $updates['approved_at'] = now();
            $updates['approved_by'] = auth()->user()->name ?? 'CF Club Admin';
            // Only paid memberships get a fee receipt; free registrations skip it
            if ($member->paid_amount == 0 && $member->membership_fee > 0) {
                $updates['paid_amount'] = $member->membership_fee;
                $updates['receipt_no'] = 'REC-' . date('Y') . '-' . str_pad($member->id + 100, 4, '0', STR_PAD_LEFT);
            }
        }

        $member->update($updates);

        if ($member->user) {
            $member->user->update([
                'is_active' => in_array($status, ['verified', 'id_card_issued']),
            ]);
        }

        return back()->with('success', "স্ট্যাটাস পরিবর্তন করে '{$member->status_badge['label_bn']}' করা হয়েছে!");
    }

    /**
     * Delete a member.
     */
    public function destroy($id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন সদস্য মুছতে পারেন।');
        $member = Member::findByAdminKey($id);
        if ($member->photo_path) {
            Storage::disk('public')->delete($member->photo_path);
        }
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'সদস্য সফলভাবে মুছে ফেলা হয়েছে!');
    }

    /**
     * Export members list to CSV.
     */
    public function exportCsv()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'শুধুমাত্র সুপার অ্যাডমিন ডাটা এক্সপোর্ট করতে পারেন।');
        $members = Member::all();
        $fileName = 'cf_club_members_' . date('Y_m_d_His') . '.csv';

        $response = new StreamedResponse(function () use ($members) {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM for UTF-8 Excel support
            fputcsv($handle, [
                'Form ID', 'Member ID', 'Name (Bengali)', 'Name (English)', 'Phone', 'Email',
                'Blood Group', 'Shift', 'Status', 'NID / Passport', 'Date of Birth',
                'Present Address', 'Permanent Address', 'Emergency Contact', 'Emergency Phone',
                'Fee Amount', 'Paid Amount', 'Receipt No', 'Approved By', 'Registration Date'
            ]);

            foreach ($members as $m) {
                fputcsv($handle, [
                    $m->form_id,
                    $m->member_id ?? 'N/A',
                    $m->name_bn,
                    $m->name_en,
                    $m->phone,
                    $m->email,
                    $m->blood_group,
                    $m->shift_label,
                    $m->status_badge['label_bn'],
                    $m->nid_passport,
                    $m->dob ? $m->dob->format('d/m/Y') : '',
                    $m->present_address,
                    $m->permanent_address,
                    $m->emergency_contact_person,
                    $m->emergency_contact_phone,
                    $m->membership_fee,
                    $m->paid_amount,
                    $m->receipt_no ?? 'N/A',
                    $m->approved_by ?? 'N/A',
                    $m->created_at->format('d/m/Y H:i')
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');
        $response->headers->set('Content-Disposition', "attachment; filename=\"{$fileName}\"");

        return $response;
    }

    // ==========================================
    // Super Admin: User & Permission Management
    // ==========================================

    /**
     * Admin users list.
     */
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Store new admin user.
     */
    public function storeUser(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'অননুমোদিত এক্সেস! শুধুমাত্র সুপার অ্যাডমিন এই কাজটি করতে পারেন।');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_bn' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:super_admin,admin,verifier,event_manager',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'name_bn' => $validated['name_bn'] ?? null,
            'email' => $validated['email'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);

        $user->syncRoles([$validated['role']]);

        return redirect()->route('admin.users.index')
            ->with('success', 'নতুন অ্যাডমিন/স্টাফ সফলভাবে তৈরি করা হয়েছে!');
    }

    /**
     * Update user role / details.
     */
    public function updateUser(Request $request, $id)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'অননুমোদিত এক্সেস!');
        }

        $user = User::findOrFail($id);

        // Security: No one can change Super Admin information except the Super Admin himself
        if ($user->role === 'super_admin' && auth()->id() !== $user->id) {
            return back()->with('error', 'নিরাপত্তাজনিত কারণে সুপার অ্যাডমিনের তথ্য অন্য কেউ পরিবর্তন করতে পারবেন না! শুধুমাত্র সুপার অ্যাডমিন নিজে তার তথ্য সম্পাদনা করতে পারেন।');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'name_bn' => 'nullable|string|max:255',
            'email' => "required|email|unique:users,email,{$user->id}",
            'role' => 'required|in:super_admin,admin,verifier,event_manager,member',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
            'password' => 'nullable|string|min:6',
        ]);

        $updates = [
            'name' => $validated['name'],
            'name_bn' => $validated['name_bn'] ?? null,
            'email' => $validated['email'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->has('is_active') ? true : false,
        ];

        if (!empty($validated['password'])) {
            $updates['password'] = Hash::make($validated['password']);
        }

        $user->update($updates);
        $user->syncRoles([$validated['role']]);

        // Sync with linked Member record if exists
        if ($user->member) {
            $user->member->update([
                'name_en' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? $user->member->phone,
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'ব্যবহারকারীর অ্যাকাউন্ট ও তথ্য সফলভাবে আপডেট করা হয়েছে!');
    }

    /**
     * Delete an admin user.
     */
    public function destroyUser($id)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'অননুমোদিত এক্সেস!');
        }

        $user = User::findOrFail($id);

        if ($user->role === 'super_admin' || $user->id === auth()->id()) {
            return back()->with('error', 'সুপার অ্যাডমিন অ্যাকাউন্ট মুছে ফেলা নিষিদ্ধ!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'ব্যবহারকারী অ্যাকাউন্ট সফলভাবে মুছে ফেলা হয়েছে!');
    }
}
