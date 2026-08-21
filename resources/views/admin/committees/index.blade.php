@extends('layouts.admin')

@section('title', 'কমিটি ব্যবস্থাপনা - CF Club')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">🏛️ ক্লাব কমিটি ও পরিষদ ব্যবস্থাপনা</h1>
        <p style="color: var(--text-muted); font-size: 14px;">কার্যনির্বাহী পরিষদ, উপ-কমিটি গঠন, মেয়াদকাল ও পদবী নির্ধারণ</p>
    </div>
    <div>
        <a href="{{ route('admin.committee.applications') }}" class="btn btn-outline btn-sm">
            📩 কমিটি আবেদনসমূহ দেখুন
        </a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    
    <!-- Left: Existing Committees List -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 17px; color: var(--text-dark); margin-bottom: 16px;">📋 সকল কমিটি ও সেশনের তালিকা</h3>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>কমিটির নাম ও সেশন</th>
                        <th>ধরন</th>
                        <th>মেয়াদকাল (Term)</th>
                        <th>মোট সদস্য</th>
                        <th>স্ট্যাটাস</th>
                        <th style="text-align: right;">একশন</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($committees as $c)
                        <tr>
                            <td>
                                <strong>{{ $c->name_bn }}</strong>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $c->name_en }} ({{ $c->session_year }})</div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $c->type_label }}</span>
                            </td>
                            <td style="font-size: 12.5px; white-space: nowrap;">
                                {{ $c->term_start ? $c->term_start->format('d/m/Y') : '-' }} হতে {{ $c->term_end ? $c->term_end->format('d/m/Y') : '-' }}
                            </td>
                            <td>
                                <span class="badge badge-secondary" style="font-size: 13px;">
                                    👥 {{ $c->members_count }} জন
                                </span>
                            </td>
                            <td>
                                @if($c->is_active)
                                    <span class="badge badge-success">সক্রিয়</span>
                                @else
                                    <span class="badge badge-danger">নিষ্ক্রিয়</span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="{{ route('admin.committees.show', $c->id) }}" class="btn btn-sm btn-primary">
                                    👥 সদস্য যুক্ত / দেখুন
                                </a>
                                <form action="{{ route('admin.committees.destroy', $c->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই কমিটিটি মুছে ফেলতে চান?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-secondary" style="color: #dc2626; border-color: #fca5a5;">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 24px; color: var(--text-muted);">
                                কোনো কমিটি তৈরি করা হয়নি। ডানপাশের ফরম থেকে নতুন কমিটি তৈরি করুন।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $committees->links() }}
        </div>
    </div>

    <!-- Right: Create New Committee Form -->
    <div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 24px; box-shadow: var(--shadow-sm); height: fit-content;">
        <h3 style="font-size: 17px; color: var(--primary-dark); margin-bottom: 16px; border-bottom: 2px solid var(--primary-light); padding-bottom: 8px;">
            ➕ নতুন কমিটি তৈরি করুন
        </h3>

        <form action="{{ route('admin.committees.store') }}" method="POST">
            @csrf

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">কমিটির নাম (বাংলা) <span class="required">*</span></label>
                <input type="text" name="name_bn" class="input-control" placeholder="যেমন: কার্যনির্বাহী কমিটি ২০২৬-২০২৭" required>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">Name (English) <span class="required">*</span></label>
                <input type="text" name="name_en" class="input-control" placeholder="Executive Committee 2026-2027" required>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">কমিটির ধরন <span class="required">*</span></label>
                <select name="committee_type" class="input-control" required>
                    <option value="executive">কার্যনির্বাহী পরিষদ (Executive Committee)</option>
                    <option value="sub_committee">উপ-কমিটি / সাব-কমিটি (Sub-Committee)</option>
                    <option value="advisory">উপদেষ্টা পরিষদ (Advisory Board)</option>
                    <option value="organizing">আয়োজক কমিটি (Organizing Committee)</option>
                </select>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">সেশন / মেয়াদ বছর <span class="required">*</span></label>
                <input type="text" name="session_year" class="input-control" placeholder="2026-2027" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 14px;">
                <div class="input-group">
                    <label class="input-label">শুরুর তারিখ</label>
                    <input type="date" name="term_start" class="input-control" value="{{ date('Y-01-01') }}">
                </div>
                <div class="input-group">
                    <label class="input-label">সমাপ্তির তারিখ</label>
                    <input type="date" name="term_end" class="input-control" value="{{ date('Y-12-31', strtotime('+1 year')) }}">
                </div>
            </div>

            <div class="input-group" style="margin-bottom: 14px;">
                <label class="input-label">বিবরণ / লক্ষ্য ও উদ্দেশ্য</label>
                <textarea name="description" rows="2" class="input-control" placeholder="কমিটির প্রধান দায়িত্ব ও সংক্ষিপ্ত বিবরণ"></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13.5px;">
                    <input type="checkbox" name="is_active" value="1" checked style="width: 18px; height: 18px; accent-color: var(--primary);">
                    <span>সক্রিয় কমিটি হিসেবে ওয়েবসাইটে প্রদর্শন করুন</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                💾 কমিটি সংরক্ষণ করুন
            </button>
        </form>
    </div>

</div>
@endsection
