<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

/**
 * Public list of approved members. Shows only non-sensitive details:
 * photo, name, member ID, shift, blood group and joining date.
 */
class MemberDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $base = Member::whereIn('status', ['verified', 'id_card_issued'])
            ->where('show_in_directory', true);

        $query = (clone $base);

        if ($request->filled('q')) {
            $q = search_term($request->input('q'));
            $query->where(function ($w) use ($q) {
                $w->where('name_bn', 'like', "%{$q}%")
                  ->orWhere('name_en', 'like', "%{$q}%")
                  ->orWhere('member_id', 'like', "%{$q}%");
            });
        }
        if (array_key_exists((string) $request->input('shift'), Member::SHIFTS)) {
            $query->where('shift', $request->input('shift'));
        }
        if (in_array($request->input('blood'), ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'], true)) {
            $query->where('blood_group', $request->input('blood'));
        }

        $perPage = in_array((int) $request->input('per_page'), [10, 20, 50, 100], true) ? (int) $request->input('per_page') : 12;

        // Committee members always first (by post), then: age, elders first (default), registration order, random, newest, oldest or by name
        $query->committeeFirst();
        $sort = $request->input('sort');
        if ($sort === 'new') {
            $query->orderByRaw('approved_at IS NULL, approved_at DESC')->orderByDesc('id');
        } elseif ($sort === 'old') {
            $query->orderByRaw('approved_at IS NULL, approved_at ASC')->orderBy('id');
        } elseif ($sort === 'reg') {
            // Registration order: the form / member number comes from the row id, so the lowest id registered first
            $query->orderBy('id');
        } elseif ($sort === 'name') {
            $query->orderBy('name_bn')->orderBy('id');
        } elseif ($sort === 'random') {
            // Random, but fixed for this visitor's session so page 2, 3 ... never repeat or skip anyone
            $seed = session('dir_seed');
            if (!$seed || $request->boolean('shuffle')) {
                $seed = random_int(1, 2000000000);
                session(['dir_seed' => $seed]);
            }
            $seed = (int) (is_array($seed) ? $seed[0] : $seed);
            if (in_array($query->getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $query->orderByRaw('RAND(?)', [$seed]);
            } else {
                // other databases: a seeded scramble of the id
                $query->orderByRaw('((id * 7919 + ?) * 104729) % 1000003', [$seed % 1000003])->orderBy('id');
            }
        } else {
            // Default: elders first (respect by age); members without a birth date go last
            $query->orderByRaw('dob IS NULL')->orderBy('dob')->orderBy('id');
        }

        $members = $query
            ->paginate($perPage)->withQueryString();

        $totals = [
            'all' => (clone $base)->count(),
            'morning' => (clone $base)->where('shift', 'morning')->count(),
            'ladies' => (clone $base)->where('shift', 'ladies')->count(),
            'evening' => (clone $base)->where('shift', 'evening')->count(),
            'night' => (clone $base)->where('shift', 'night')->count(),
        ];

        // Newest approved members for the welcome strip (only on the unfiltered first page)
        $newest = $request->hasAny(['q', 'shift', 'blood']) || $members->currentPage() > 1 ? collect()
            : (clone $base)->orderByDesc('approved_at')->orderByDesc('id')->limit(8)->get(['id', 'name_bn', 'name_en', 'photo_path', 'approved_at']);

        $totals['partners'] = \App\Models\Partner::forDisplay()->count();
        $totals['events'] = rescue(fn () => \App\Models\Event::count(), 0, false);

        // Committee designations (active committees only) for the members on this page
        $designations = rescue(fn () => \App\Models\CommitteeMember::query()
            ->whereIn('member_id', $members->pluck('id'))
            ->whereHas('committee', fn ($c) => $c->where('is_active', true))
            ->orderBy('rank_order')
            ->get(['member_id', 'designation_bn'])
            ->groupBy('member_id')
            ->map(fn ($rows) => $rows->pluck('designation_bn')->unique()->values()), collect(), false);

        return view('public.members.index', compact('members', 'totals', 'newest', 'designations'));
    }
}
