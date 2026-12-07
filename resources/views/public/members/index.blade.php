@extends('layouts.app')

@section('title', 'সদস্য তালিকা - ' . setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব'))
@section('meta_description', setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') . '-এর অনুমোদিত স্থায়ী সদস্যদের তালিকা — সকাল, বিকাল ও মহিলা শিফট।')

@section('robots', 'noindex, nofollow')

@section('content')
<style>
.dir-stats{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:14px;}
.dir-stats span{background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);padding:6px 14px;border-radius:50px;font-size:13px;font-weight:700;color:#fff;}
.dir-filter{display:flex;gap:10px;flex-wrap:wrap;align-items:center;}
.dir-filter .input-control{margin:0;}
.dir-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
@media (max-width:900px){.dir-grid{grid-template-columns:repeat(3,1fr);}}
.dir-card{background:#fff;border:1px solid var(--border-color);border-radius:14px;padding:16px 12px;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,.05);transition:transform .15s, box-shadow .15s;}
.dir-card:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,.08);}
.dir-photo{width:92px;height:110px;border-radius:10px;object-fit:cover;border:3px solid var(--primary);margin:0 auto 10px;display:block;background:#f1f5f9;}
.dir-initial{width:92px;height:110px;border-radius:10px;border:3px solid var(--primary);margin:0 auto 10px;display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:#fff;background:linear-gradient(135deg,#059669,#047857);}
.dir-name{font-weight:800;font-size:14.5px;color:var(--text-dark);line-height:1.35;}
.dir-name-en{font-size:12px;color:var(--text-muted);margin-top:1px;}
.dir-id{display:inline-block;margin-top:8px;font-family:monospace;font-size:11.5px;font-weight:700;color:var(--primary-dark);background:#ecfdf5;padding:2px 8px;border-radius:6px;}
.dir-tags{display:flex;gap:6px;justify-content:center;flex-wrap:wrap;margin-top:8px;font-size:11.5px;}
.dir-tags span{background:#f1f5f9;padding:2px 8px;border-radius:20px;color:#334155;font-weight:600;}
.dir-tags .blood{background:#fee2e2;color:#b91c1c;}
@media (max-width:600px){.dir-grid{grid-template-columns:repeat(2,1fr);gap:10px;}.dir-photo,.dir-initial{width:76px;height:92px;}}
.dir-pager{display:flex;justify-content:center;align-items:center;gap:10px;margin-top:24px;flex-wrap:wrap;}
.dir-pager a,.dir-pager span.btn-disabled{display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:10px;font-weight:700;font-size:14px;text-decoration:none;}
.dir-pager a{background:var(--primary);color:#fff;}
.dir-pager a:hover{background:var(--primary-dark);}
.dir-pager span.btn-disabled{background:#e2e8f0;color:#94a3b8;cursor:not-allowed;}
.dir-pager .dir-page-info{font-size:14px;color:var(--text-muted);font-weight:600;}
</style>

<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <h1 class="hero-title" style="font-size: 30px;">সদস্য তালিকা</h1>
        <p class="hero-subtitle">{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}-এর অনুমোদিত স্থায়ী সদস্যবৃন্দ</p>
        <div class="dir-stats">
            <span>মোট সদস্য: {{ $totals['all'] }} জন</span>
            <span>সকাল: {{ $totals['morning'] }}</span>
            <span>মহিলা: {{ $totals['ladies'] }}</span>
            <span>বিকাল: {{ $totals['evening'] }}</span>
        </div>
    </div>
</section>

<div class="container" style="margin-top: 24px; margin-bottom: 60px;">

    <!-- Search & filters -->
    <div class="form-card" style="margin-top: 0; margin-bottom: 20px; padding: 16px 18px;">
        <form method="GET" action="{{ route('members.directory') }}" class="dir-filter">
            <input type="text" name="q" class="input-control" value="{{ request('q') }}" placeholder="নাম বা মেম্বার আইডি দিয়ে খুঁজুন..." style="flex: 1; min-width: 200px;">
            <select name="shift" class="input-control" style="width: 150px;" onchange="this.form.submit()">
                <option value="">সব শিফট</option>
                <option value="morning" {{ request('shift') == 'morning' ? 'selected' : '' }}>সকাল</option>
                <option value="ladies" {{ request('shift') == 'ladies' ? 'selected' : '' }}>মহিলা</option>
                <option value="evening" {{ request('shift') == 'evening' ? 'selected' : '' }}>বিকাল</option>
            </select>
            <select name="blood" class="input-control" style="width: 150px;" onchange="this.form.submit()">
                <option value="">সব রক্তের গ্রুপ</option>
                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                    <option value="{{ $bg }}" {{ request('blood') == $bg ? 'selected' : '' }}>🩸 {{ $bg }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">খুঁজুন</button>
            @if(request()->hasAny(['q', 'shift', 'blood']))
                <a href="{{ route('members.directory') }}" class="btn btn-outline btn-sm">রিসেট</a>
            @endif
        </form>
    </div>

    @if($members->isEmpty())
        <div class="form-card" style="text-align: center; padding: 40px;">
            <h3 style="color: var(--text-dark); margin-bottom: 8px;">কোনো সদস্য পাওয়া যায়নি</h3>
            <p style="color: var(--text-muted); margin-bottom: 16px;">অন্য নাম বা ফিল্টার দিয়ে চেষ্টা করুন।</p>
            <a href="{{ route('register') }}" class="btn btn-primary">সদস্য হতে আবেদন করুন</a>
        </div>
    @else
        <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 10px;">
            মোট {{ $members->total() }} জন সদস্য — {{ $members->firstItem() }}–{{ $members->lastItem() }} দেখানো হচ্ছে
        </div>
        <div class="dir-grid">
            @foreach($members as $m)
                <div class="dir-card">
                    @if($m->photo_path)
                        <img class="dir-photo" src="{{ storage_asset($m->photo_path) }}" alt="{{ $m->name_bn }}" loading="lazy">
                    @else
                        <div class="dir-initial">{{ mb_substr($m->name_bn ?: $m->name_en, 0, 1) }}</div>
                    @endif
                    <div class="dir-name">{{ $m->name_bn }}</div>
                    <div class="dir-name-en">{{ $m->name_en }}</div>
                    @if($m->member_id)
                        <div class="dir-id">{{ $m->member_id }}</div>
                    @endif
                    <div class="dir-tags">
                        <span>{{ ['morning' => 'সকাল', 'ladies' => 'মহিলা', 'evening' => 'বিকাল'][$m->shift] ?? $m->shift }}</span>
                        @if($m->blood_group)<span class="blood">🩸 {{ $m->blood_group }}</span>@endif
                    </div>
                </div>
            @endforeach
        </div>

        @if($members->hasPages())
            <nav class="dir-pager" aria-label="পৃষ্ঠা">
                @if($members->onFirstPage())
                    <span class="btn-disabled">← আগের</span>
                @else
                    <a href="{{ $members->previousPageUrl() }}">← আগের</a>
                @endif

                <span class="dir-page-info">পৃষ্ঠা {{ $members->currentPage() }} / {{ $members->lastPage() }}</span>

                @if($members->hasMorePages())
                    <a href="{{ $members->nextPageUrl() }}">পরের {{ min($members->perPage(), $members->total() - $members->currentPage() * $members->perPage()) }} জন →</a>
                @else
                    <span class="btn-disabled">পরের →</span>
                @endif
            </nav>
        @endif
    @endif

    <div class="form-card" style="margin-top: 30px; text-align: center; padding: 22px;">
        <h3 style="color: var(--primary-dark); margin-bottom: 6px;">আপনিও সদস্য হতে চান?</h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 12px;">অনলাইনে আবেদন করুন{{ (float) setting('membership_fee', 0) <= 0 ? ' — নিবন্ধন সম্পূর্ণ বিনামূল্যে' : '' }}।</p>
        <a href="{{ route('register') }}" class="btn btn-primary">সদস্যপদের জন্য আবেদন করুন →</a>
    </div>
</div>
@endsection
