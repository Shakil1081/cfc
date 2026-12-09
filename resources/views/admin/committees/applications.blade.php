@extends('layouts.admin')

@section('title', 'কমিটি আবেদনসমূহ - চন্দ্রিমা ফিটনেস ক্লাব')

@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="font-size: 24px; color: var(--text-dark); margin-bottom: 4px;">📩 কমিটি সদস্যপদ আবেদনসমূহ</h1>
        <p style="color: var(--text-muted); font-size: 14px;">সাধারণ সদস্যদের পক্ষ থেকে কমিটিতে দায়িত্ব পালনের জন্য জমাকৃত আবেদন</p>
    </div>
    @php $applyUrl = route('committee.apply'); @endphp
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        @php $applyOpen = \App\Models\Committee::applicationsOpen(); @endphp
        @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
        <form action="{{ route('admin.committee.applications.toggle') }}" method="POST" style="display: inline;"
              onsubmit="return confirm(this.dataset.msg)" data-msg="{{ $applyOpen ? 'আবেদন ফর্ম বন্ধ করবেন? সদস্যরা আর নতুন আবেদন করতে পারবেন না।' : 'আবেদন ফর্ম চালু করবেন?' }}">
            @csrf
            <button type="submit" class="btn btn-sm" style="font-weight: 700; border: 1.5px solid {{ $applyOpen ? '#10b981' : '#f87171' }}; background: {{ $applyOpen ? '#ecfdf5' : '#fef2f2' }}; color: {{ $applyOpen ? '#047857' : '#b91c1c' }};">
                {{ $applyOpen ? '🟢 আবেদন চালু — বন্ধ করুন' : '🔴 আবেদন বন্ধ — চালু করুন' }}
            </button>
        </form>
        @else
            <span class="btn btn-sm" style="cursor: default; background: {{ $applyOpen ? '#ecfdf5' : '#fef2f2' }}; color: {{ $applyOpen ? '#047857' : '#b91c1c' }};">{{ $applyOpen ? '🟢 আবেদন চালু' : '🔴 আবেদন বন্ধ' }}</span>
        @endif
        <a href="{{ $applyUrl }}" target="_blank" class="btn btn-primary btn-sm">📝 আবেদন ফর্ম খুলুন ↗</a>
        <button type="button" class="btn btn-outline btn-sm" onclick="var b=this; navigator.clipboard.writeText({{ json_encode($applyUrl) }}).then(function(){ b.textContent='✓ লিংক কপি হয়েছে'; setTimeout(function(){ b.textContent='🔗 লিংক কপি'; }, 1800); });">🔗 লিংক কপি</button>
        <a href="https://wa.me/?text={{ rawurlencode('চন্দ্রিমা ফিটনেস ক্লাবের কমিটিতে দায়িত্ব পালনে আগ্রহী সদস্যরা এই লিংকে আবেদন করুন: ' . $applyUrl) }}" target="_blank" rel="noopener" class="btn btn-sm" style="background: #25d366; color: #fff;">💬 WhatsApp-এ শেয়ার</a>
        <a href="{{ route('admin.committees.index') }}" class="btn btn-secondary btn-sm">🏛️ কমিটি তালিকা</a>
    </div>
</div>

<div style="background: #fff; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 22px; box-shadow: var(--shadow-sm);">
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>আবেদন নং ও তারিখ</th>
                    <th>আবেদনকারী</th>
                    <th>কমিটি</th>
                    <th>কাঙ্খিত পদবী</th>
                    <th>অভিজ্ঞতা ও পরিকল্পনা</th>
                    <th>স্ট্যাটাস</th>
                    <th style="text-align: right;">সিদ্ধান্ত / অনুমোদন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    <tr>
                        <td>
                            <strong>{{ $app->application_no }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $app->created_at->format('d/m/Y h:i A') }}</div>
                        </td>
                        <td>
                            <strong>{{ $app->name_bn }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $app->name_en }}</div>
                            <div style="font-size: 12px; color: var(--primary);">📞 {{ $app->phone }}</div>
                        </td>
                        <td>
                            <strong style="color: var(--primary-dark);">{{ $app->committee ? $app->committee->name_bn : 'সাধারণ' }}</strong>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $app->committee ? $app->committee->session_year : '' }}</div>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $app->preferred_designation }}</span>
                        </td>
                        <td style="max-width: 250px; font-size: 12.5px; line-height: 1.4;">
                            {{ Str::limit($app->experience_plan, 90) }}
                        </td>
                        <td>
                            <span class="badge {{ $app->status_badge['class'] }}">
                                {{ $app->status_badge['label_bn'] }}
                            </span>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            @if($app->status == 'pending')
                                <form action="{{ route('admin.committee.applications.approve', $app->id) }}" method="POST" style="display: inline-flex; gap: 6px;">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <input type="hidden" name="designation_bn" value="{{ $app->preferred_designation }}">
                                    <button type="submit" class="btn btn-sm btn-primary" title="কমিটিতে অনুমোদন করুন" onclick="return confirm('আপনি কি এই আবেদনকারীকে কমিটিতে মনোনীত করতে চান?')">
                                        ✓ অনুমোদন
                                    </button>
                                </form>
                                <form action="{{ route('admin.committee.applications.approve', $app->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-sm btn-secondary" style="color: #dc2626; border-color: #fca5a5;" onclick="return confirm('আপনি কি এই আবেদন বাতিল করতে চান?')">
                                        ✕ বাতিল
                                    </button>
                                </form>
                            @else
                                <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">নিষ্পন্ন</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">
                            বর্তমানে কোনো নতুন কমিটি আবেদন জমা নেই।
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $applications->links() }}
    </div>

</div>
@endsection
