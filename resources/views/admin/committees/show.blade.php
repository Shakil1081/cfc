@extends('layouts.admin')

@section('title', "কমিটি বিস্তারিত - {$committee->name_bn}")

@section('content')
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <a href="{{ route('admin.committees.index') }}" style="color: var(--text-muted); font-size: 13.5px;">← সকল কমিটির তালিকায় ফিরুন</a>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-top: 4px;">{{ $committee->name_bn }}</h1>
        <p style="color: var(--text-muted); font-size: 14px;">{{ $committee->name_en }} • সেশন: {{ $committee->session_year }} ({{ $committee->term_start ? $committee->term_start->format('d/m/Y') : '' }} হতে {{ $committee->term_end ? $committee->term_end->format('d/m/Y') : '' }})</p>
    </div>
    
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('committees.index') }}" target="_blank" class="btn btn-outline btn-sm">
            🌐 পাবলিক পেজে দেখুন
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    
    <!-- Left: Assigned Committee Members Table -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="font-size: 17px; color: var(--text-dark); margin: 0;">👥 কমিটিতে যুক্ত সদস্যদের তালিকা ({{ $committee->members->count() }} জন)</h3>
            <span class="badge badge-info">{{ $committee->type_label }}</span>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ক্রম / Rank</th>
                        <th>ছবি ও নাম</th>
                        <th>মেম্বার আইডি</th>
                        <th>পদবী (Designation)</th>
                        <th>মোবাইল</th>
                        <th style="text-align: right;">একশন</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($committee->members as $cm)
                        <tr>
                            <td>
                                <span class="badge badge-secondary">#{{ $cm->rank_order }}</span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 38px; height: 44px; border-radius: 6px; overflow: hidden; background: #ecfdf5; display: flex; align-items: center; justify-content: center; font-size: 18px; border: 1px solid var(--primary);">
                                        @if($cm->member && $cm->member->photo_path)
                                            <img src="{{ $cm->member->photo_url }}" alt="Photo" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $cm->member ? $cm->member->name_bn : 'অজ্ঞাত' }}</strong>
                                        <div style="font-size: 12px; color: var(--text-muted);">{{ $cm->member ? $cm->member->name_en : '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <code>{{ $cm->member ? ($cm->member->member_id ?? $cm->member->form_id) : '-' }}</code>
                            </td>
                            <td>
                                <strong style="color: var(--primary-dark); font-size: 14px;">{{ $cm->designation_bn }}</strong>
                                @if($cm->designation_en)
                                    <div style="font-size: 11.5px; color: var(--text-muted);">{{ $cm->designation_en }}</div>
                                @endif
                            </td>
                            <td style="font-size: 13px;">{{ $cm->member ? $cm->member->phone : '-' }}</td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="{{ route('admin.committees.members.remove', [$committee->id, $cm->member_id]) }}" method="POST" style="display: inline;" onsubmit="return confirm('আপনি কি এই সদস্যকে কমিটি থেকে বাদ দিতে চান?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-secondary" style="color: #dc2626; border-color: #fca5a5;" title="কমিটি থেকে অপসারণ">🗑️ বাদ দিন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                এই কমিটিতে এখনও কোনো সদস্য যুক্ত করা হয়নি। ডানপাশের ফরম থেকে নিবন্ধিত সদস্য নির্বাচন করে পদবী প্রদান করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right: Assign Existing Member Form -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm); height: fit-content;">
        <h3 style="font-size: 17px; color: var(--primary-dark); margin-bottom: 16px; border-bottom: 2px solid var(--primary-light); padding-bottom: 8px;">
            ➕ বিদ্যমান সদস্যকে কমিটিতে যুক্ত করুন
        </h3>

        <form action="{{ route('admin.committees.members.add', $committee->id) }}" method="POST">
            @csrf

            <!-- Member Dropdown from Database -->
            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">ক্লাব সদস্য নির্বাচন করুন <span class="required">*</span></label>
                <select name="member_id" class="input-control" required>
                    <option value="">নিবন্ধিত সদস্য নির্বাচন করুন</option>
                    @foreach($availableMembers as $m)
                        <option value="{{ $m->id }}">
                            {{ $m->name_bn }} ({{ $m->name_en }}) — {{ $m->member_id ?? $m->form_id }} [{{ $m->phone }}]
                        </option>
                    @endforeach
                </select>
                <span class="input-help">শুধুমাত্র রেজিস্টার্ড মেম্বারদের কমিটিতে যুক্ত করা যাবে</span>
            </div>

            <!-- Designation (Bangla) -->
            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">পদবী (বাংলা) <span class="required">*</span></label>
                <input type="text" name="designation_bn" class="input-control" list="adminDesignationList" placeholder="যেমন: সভাপতি / সাধারণ সম্পাদক" required>
                <datalist id="adminDesignationList">
                    <option value="সভাপতি (President)">
                    <option value="সহ-সভাপতি (Vice President)">
                    <option value="সাধারণ সম্পাদক (General Secretary)">
                    <option value="যুগ্ম-সাধারণ সম্পাদক (Joint Secretary)">
                    <option value="কোষাধ্যক্ষ (Treasurer)">
                    <option value="সাংগঠনিক সম্পাদক (Organizing Secretary)">
                    <option value="ক্রীড়া ও ফিটনেস সম্পাদক (Sports & Fitness Secretary)">
                    <option value="দপ্তর ও প্রচার সম্পাদক (Office & Media Secretary)">
                    <option value="মাঠ ও সরঞ্জাম রক্ষণাবেক্ষণ সম্পাদক (Ground Secretary)">
                    <option value="কার্যকরী সদস্য (Executive Member)">
                    <option value="উপদেষ্টা (Advisor)">
                </datalist>
            </div>

            <!-- Designation (English) -->
            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">Designation (English)</label>
                <input type="text" name="designation_en" class="input-control" placeholder="e.g. President / General Secretary">
            </div>

            <!-- Rank Order -->
            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">ক্রম / Rank Order <span class="required">*</span></label>
                <input type="number" name="rank_order" class="input-control" value="{{ ($committee->members->count() + 1) }}" required>
                <span class="input-help">১ = সভাপতি, ২ = সহ-সভাপতি, ৩ = সাধারণ সম্পাদক ইত্যাদি</span>
            </div>

            <!-- Remarks -->
            <div class="input-group" style="margin-bottom: 20px;">
                <label class="input-label">মন্তব্য / বিশেষ দায়িত্ব (ঐচ্ছিক)</label>
                <input type="text" name="remarks" class="input-control" placeholder="যেমন: সকাল শিফট তদারকি">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                ➕ সদস্য ও পদবী সংরক্ষণ করুন
            </button>
        </form>
    </div>

</div>
@endsection
