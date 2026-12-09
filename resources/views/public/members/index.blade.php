@extends('layouts.app')

@section('title', 'সদস্য তালিকা - ' . setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব'))
@section('meta_description', setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') . '-এর অনুমোদিত স্থায়ী সদস্যদের তালিকা — সকাল, বিকাল ও মহিলা শিফট।')

@section('robots', 'noindex, nofollow')

@section('content')
<style>
.dir-stats{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:16px;}
.dir-stats .st{background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.25);padding:10px 16px;border-radius:14px;color:#fff;min-width:104px;text-align:center;}
.dir-stats .st b{display:block;font-size:24px;font-weight:800;line-height:1.1;}
.dir-stats .st small{font-size:12.5px;opacity:.9;font-weight:600;}
.hero-cta{display:inline-flex;align-items:center;gap:8px;margin-top:18px;background:#fbbf24;color:#1f2937;font-weight:800;padding:12px 24px;border-radius:50px;text-decoration:none;box-shadow:0 6px 18px rgba(0,0,0,.25);font-size:15.5px;}
.hero-cta:hover{background:#f59e0b;color:#111;}
.why-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
@media (max-width:900px){.why-grid{grid-template-columns:repeat(2,1fr);}}
.why{background:#fff;border:1px solid var(--border-color);border-radius:14px;padding:16px 14px;box-shadow:0 1px 3px rgba(0,0,0,.05);}
.why .ic{font-size:28px;}
.why h4{font-size:15px;margin:6px 0 4px;color:var(--primary-dark);}
.why p{font-size:12.8px;color:var(--text-muted);margin:0;line-height:1.5;}
.why a{color:var(--primary);font-weight:700;font-size:12.8px;}
.new-wrap{background:linear-gradient(135deg,#ecfdf5,#fefce8);border:1px solid #a7f3d0;border-radius:16px;padding:16px 18px;margin-bottom:24px;}
.new-wrap h3{font-size:17px;color:var(--primary-dark);margin:0 0 12px;}
.new-row{display:flex;gap:14px;overflow-x:auto;padding-bottom:6px;scroll-snap-type:x mandatory;}
.new-m{flex:0 0 96px;text-align:center;scroll-snap-align:start;}
@media (min-width:700px){.new-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(96px,1fr));justify-items:center;overflow:visible;gap:10px;}.new-m{flex:none;width:100%;max-width:130px;}}
.new-m img,.new-m .ini{width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 0 0 2px var(--primary);display:block;margin:0 auto 6px;background:#f1f5f9;}
.new-m .ini{display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;color:#fff;background:linear-gradient(135deg,#059669,#047857);}
.new-m .nm{font-size:12.5px;font-weight:700;color:var(--text-dark);line-height:1.3;}
.new-m .wl{font-size:11px;color:#b45309;font-weight:700;}
.dir-filter{display:flex;gap:10px;flex-wrap:wrap;align-items:center;}
.dir-filter .input-control{margin:0;}
.dir-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
@media (max-width:900px){.dir-grid{grid-template-columns:repeat(3,1fr);}}
.dir-card{background:#fff;border:1px solid var(--border-color);border-radius:14px;padding:16px 12px;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,.05);transition:transform .15s, box-shadow .15s;}
.dir-card{cursor:pointer;}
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
.mm-back{position:fixed;inset:0;background:rgba(15,23,42,.72);display:none;align-items:center;justify-content:center;z-index:9999;padding:16px;}
.mm-back.open{display:flex;animation:mmf .18s ease;}
@keyframes mmf{from{opacity:0}to{opacity:1}}
.mm-box{background:#fff;border-radius:20px;max-width:440px;width:100%;max-height:92vh;overflow:auto;position:relative;text-align:center;padding:0 0 22px;box-shadow:0 20px 60px rgba(0,0,0,.4);animation:mmz .2s ease;}
@keyframes mmz{from{transform:scale(.92)}to{transform:scale(1)}}
.mm-top{background:linear-gradient(135deg,#065f46,#059669);height:90px;border-radius:20px 20px 0 0;}
.mm-box .dir-photo,.mm-box .dir-initial{width:190px;height:230px;margin:-60px auto 14px;border:5px solid #fff;box-shadow:0 6px 20px rgba(0,0,0,.2);border-radius:16px;}
.mm-box .dir-initial{font-size:80px;}
.mm-box .dir-name{font-size:22px;}
.mm-box .dir-name-en{font-size:15px;}
.mm-box .dir-id{font-size:14px;padding:4px 12px;margin-top:12px;}
.mm-box .dir-tags{font-size:14px;margin-top:12px;}
.mm-box .dir-tags span{padding:4px 12px;}
.dir-desig{display:inline-block;margin-top:6px;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;font-size:11.5px;font-weight:700;padding:3px 10px;border-radius:20px;}
.mm-box .dir-desig{font-size:14px;padding:5px 14px;}
.mm-since{margin-top:12px;color:var(--text-muted);font-size:13.5px;font-weight:600;}
.mm-club{margin-top:14px;font-size:13px;color:var(--primary-dark);font-weight:700;}
.mm-x{position:absolute;top:10px;right:12px;width:36px;height:36px;border-radius:50%;border:none;background:rgba(255,255,255,.9);font-size:20px;cursor:pointer;line-height:1;}
</style>

<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <h1 class="hero-title" style="font-size: 30px;">সদস্য তালিকা</h1>
        <p class="hero-subtitle">{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}-এর অনুমোদিত স্থায়ী সদস্যবৃন্দ</p>
        <div class="dir-stats">
            <div class="st"><b class="cnt" data-n="{{ $totals['all'] }}">{{ $totals['all'] }}</b><small>👥 মোট সদস্য</small></div>
            <div class="st"><b class="cnt" data-n="{{ $totals['morning'] }}">{{ $totals['morning'] }}</b><small>🌅 সকাল শিফট</small></div>
            <div class="st"><b class="cnt" data-n="{{ $totals['ladies'] }}">{{ $totals['ladies'] }}</b><small>👩 মহিলা শিফট</small></div>
            <div class="st"><b class="cnt" data-n="{{ $totals['evening'] }}">{{ $totals['evening'] }}</b><small>🌇 বিকাল শিফট</small></div>
            @if(($totals['night'] ?? 0) > 0)
                <div class="st"><b class="cnt" data-n="{{ $totals['night'] }}">{{ $totals['night'] }}</b><small>🌙 রাত্রি শিফট</small></div>
            @endif
            @if($totals['partners'] > 0)
                <div class="st"><b class="cnt" data-n="{{ $totals['partners'] }}">{{ $totals['partners'] }}</b><small>🎁 ছাড় সুবিধা</small></div>
            @endif
        </div>
        <a href="{{ route('register') }}" class="hero-cta">✍️ এখনই ফ্রি নিবন্ধন করুন →</a>
    </div>
</section>

<div class="container" style="margin-top: 24px; margin-bottom: 60px;">

    @if(!request()->hasAny(['q', 'shift', 'blood', 'page']))
    <!-- Why join -->
    <div class="why-grid">
        <div class="why"><div class="ic">🆓</div><h4>সম্পূর্ণ ফ্রি নিবন্ধন</h4><p>কোনো ফি নেই — ২ মিনিটে অনলাইনে ফরম পূরণ করুন।</p></div>
        <div class="why"><div class="ic">🎁</div><h4>সদস্য ছাড় সুবিধা</h4><p>হাসপাতাল ও প্রতিষ্ঠানে সদস্যদের জন্য বিশেষ ছাড়। <a href="{{ route('benefits') }}">দেখুন →</a></p></div>
        <div class="why"><div class="ic">🏃</div><h4>নিয়মিত ইভেন্ট</h4><p>দৌড়, ফিটনেস ক্যাম্প ও সামাজিক আয়োজনে অংশ নিন। <a href="{{ route('events.index') }}">ইভেন্ট →</a></p></div>
        <div class="why"><div class="ic">🤝</div><h4>বন্ধুত্বপূর্ণ কমিউনিটি</h4><p>সকাল, বিকাল ও মহিলা শিফটে একসাথে সুস্থ থাকুন।</p></div>
    </div>

    @if($newest->isNotEmpty())
    <!-- Newest members -->
    <div class="new-wrap">
        <h3>🎉 নতুন যোগ দিয়েছেন — স্বাগতম!</h3>
        <div class="new-row">
            @foreach($newest as $n)
                <div class="new-m">
                    @if($n->photo_path)
                        <img src="{{ storage_asset($n->photo_path) }}" alt="{{ $n->name_bn }}" loading="lazy">
                    @else
                        <div class="ini">{{ mb_substr($n->name_bn ?: $n->name_en, 0, 1) }}</div>
                    @endif
                    <div class="nm">{{ $n->name_bn ?: $n->name_en }}</div>
                    <div class="wl">স্বাগতম 👋</div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
    @endif

    <!-- Search & filters -->
    <div class="form-card" style="margin-top: 0; margin-bottom: 20px; padding: 16px 18px;">
        <form method="GET" action="{{ route('members.directory') }}" class="dir-filter">
            <input type="text" name="q" class="input-control" value="{{ request('q') }}" placeholder="নাম বা মেম্বার আইডি দিয়ে খুঁজুন..." style="flex: 1; min-width: 200px;">
            <select name="shift" class="input-control" style="width: 150px;" onchange="this.form.submit()">
                <option value="">সব শিফট</option>
                @foreach(\App\Models\Member::SHIFTS_SHORT as $sk => $sl)
                    <option value="{{ $sk }}" {{ request('shift') == $sk ? 'selected' : '' }}>{{ $sl }}</option>
                @endforeach
            </select>
            <select name="blood" class="input-control" style="width: 150px;" onchange="this.form.submit()">
                <option value="">সব রক্তের গ্রুপ</option>
                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                    <option value="{{ $bg }}" {{ request('blood') == $bg ? 'selected' : '' }}>🩸 {{ $bg }}</option>
                @endforeach
            </select>
            <select name="sort" class="input-control" style="width: 150px;" onchange="this.form.submit()" title="সাজানোর ক্রম">
                <option value="">🙏 বয়স অনুযায়ী (বড়রা আগে)</option>
                <option value="reg" {{ request('sort') === 'reg' ? 'selected' : '' }}>🔢 নিবন্ধন ক্রম</option>
                <option value="random" {{ request('sort') === 'random' ? 'selected' : '' }}>🔀 এলোমেলো</option>
                <option value="new" {{ request('sort') === 'new' ? 'selected' : '' }}>🆕 নতুন আগে</option>
                <option value="old" {{ request('sort') === 'old' ? 'selected' : '' }}>📜 পুরাতন আগে</option>
                <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>🔤 নাম অনুযায়ী</option>
            </select>
            <select name="per_page" class="input-control" style="width: 130px;" onchange="this.form.submit()" title="প্রতি পৃষ্ঠায় কতজন">
                @foreach([10, 20, 50, 100] as $pp)
                    <option value="{{ $pp }}" {{ (int) request('per_page') === $pp ? 'selected' : '' }}>{{ $pp }} জন</option>
                @endforeach
                @unless(in_array((int) request('per_page'), [10, 20, 50, 100], true))
                    <option value="" selected>প্রতি পৃষ্ঠায়</option>
                @endunless
            </select>
            <button type="submit" class="btn btn-primary btn-sm">খুঁজুন</button>
            @if(request()->hasAny(['q', 'shift', 'blood', 'per_page', 'sort']))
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
                <div class="dir-card" role="button" tabindex="0" title="বড় করে দেখুন"
                     data-since="{{ $m->approved_at ? \Carbon\Carbon::parse($m->approved_at)->format('M Y') : '' }}">
                    @if($m->photo_path)
                        <img class="dir-photo" src="{{ storage_asset($m->photo_path) }}" alt="{{ $m->name_bn }}" loading="lazy">
                    @else
                        <div class="dir-initial">{{ mb_substr($m->name_bn ?: $m->name_en, 0, 1) }}</div>
                    @endif
                    <div class="dir-name">{{ $m->name_bn }}</div>
                    <div class="dir-name-en">{{ $m->name_en }}</div>
                    @foreach($designations[$m->id] ?? [] as $d)
                        <div class="dir-desig">⭐ {{ $d }}</div>
                    @endforeach
                    @if($m->member_id)
                        <div class="dir-id">{{ $m->member_id }}</div>
                    @endif
                    <div class="dir-tags">
                        <span>{{ \App\Models\Member::SHIFTS_SHORT[$m->shift] ?? $m->shift }}</span>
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
<div class="mm-back" id="mmBack" aria-hidden="true">
    <div class="mm-box" role="dialog" aria-modal="true">
        <button type="button" class="mm-x" id="mmX" aria-label="বন্ধ করুন">✕</button>
        <div class="mm-top"></div>
        <div id="mmBody"></div>
        <div class="mm-club">✅ {{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }} — অনুমোদিত সদস্য</div>
    </div>
</div>
<script>
// Member card → large popup (uses only what is already on the card)
(function () {
    var back = document.getElementById('mmBack'), body = document.getElementById('mmBody');
    function open(card) {
        body.innerHTML = card.innerHTML;
        var img = body.querySelector('img'); if (img) img.removeAttribute('loading');
        if (card.dataset.since) {
            var d = document.createElement('div'); d.className = 'mm-since';
            d.textContent = '📅 সদস্য: ' + card.dataset.since + ' থেকে'; body.appendChild(d);
        }
        back.classList.add('open'); back.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function close() { back.classList.remove('open'); back.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; }
    document.querySelectorAll('.dir-card').forEach(function (c) {
        c.addEventListener('click', function () { open(c); });
        c.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(c); } });
    });
    document.getElementById('mmX').addEventListener('click', close);
    back.addEventListener('click', function (e) { if (e.target === back) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
})();
// Count-up animation for the hero numbers
(function () {
    var els = document.querySelectorAll('.dir-stats .cnt');
    els.forEach(function (el) {
        var n = parseInt(el.dataset.n, 10) || 0, t0 = null;
        if (n < 2) return;
        el.textContent = '0';
        function step(ts) {
            t0 = t0 || ts;
            var p = Math.min((ts - t0) / 1200, 1);
            el.textContent = Math.round(n * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });
})();
</script>
@endsection
