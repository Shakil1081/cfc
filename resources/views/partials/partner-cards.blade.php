{{-- Discount cards. Needs $partners (collection of App\Models\Partner). --}}
<style>
.ben-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:16px;}
.ben-card{position:relative;background:#fff;border:1px solid var(--border-color);border-radius:14px;padding:16px;display:flex;flex-direction:column;gap:8px;box-shadow:0 1px 3px rgba(0,0,0,.05);}
.ben-badge{position:absolute;top:12px;right:12px;background:linear-gradient(135deg,#dc2626,#f97316);color:#fff;font-weight:900;font-size:20px;line-height:1;padding:10px 12px;border-radius:12px;text-align:center;box-shadow:0 4px 12px rgba(220,38,38,.3);}
.ben-badge small{display:block;font-size:10px;font-weight:700;margin-top:2px;letter-spacing:.5px;}
.ben-head{display:flex;gap:10px;align-items:center;padding-right:76px;}
.ben-logo{width:48px;height:48px;border-radius:10px;object-fit:contain;background:#f8fafc;border:1px solid var(--border-color);flex-shrink:0;}
.ben-icon{width:48px;height:48px;border-radius:10px;background:#ecfdf5;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;}
.ben-name{font-weight:800;font-size:15px;color:var(--text-dark);line-height:1.3;}
.ben-cat{font-size:12px;color:var(--text-muted);}
.ben-offer{font-size:13.5px;font-weight:700;color:#b91c1c;}
.ben-details{font-size:12.5px;color:#475569;line-height:1.5;}
.ben-meta{font-size:12.5px;color:#334155;display:flex;flex-direction:column;gap:3px;margin-top:auto;padding-top:8px;border-top:1px dashed var(--border-color);}
.ben-meta a{color:var(--primary);font-weight:600;}
</style>
<div class="ben-grid">
    @foreach($partners as $p)
        <div class="ben-card">
            @if($p->percent_label)
                <div class="ben-badge">{{ $p->percent_label }}<small>ছাড়</small></div>
            @endif
            <div class="ben-head">
                @if($p->logo_path)
                    <img class="ben-logo" src="{{ storage_asset($p->logo_path) }}" alt="{{ $p->name }}" loading="lazy">
                @else
                    <div class="ben-icon">{{ $p->category_icon }}</div>
                @endif
                <div>
                    <div class="ben-name">{{ $p->name }}</div>
                    <div class="ben-cat">{{ $p->category_icon }} {{ $p->category_label }}</div>
                </div>
            </div>
            @if($p->discount_text)
                <div class="ben-offer">{{ $p->discount_text }}</div>
            @endif
            @if($p->details)
                <div class="ben-details">{!! nl2br(e($p->details)) !!}</div>
            @endif
            <div class="ben-meta">
                @if($p->address)<div>📍 {{ $p->address }}</div>@endif
                @if($p->phone)<div>📞 <a href="tel:{{ preg_replace('/[^\d+]/', '', $p->phone) }}">{{ $p->phone }}</a></div>@endif
                @if($p->website)<div>🔗 <a href="{{ $p->website }}" target="_blank" rel="noopener nofollow">ওয়েবসাইট / পেজ</a></div>@endif
                @if($p->valid_until)<div style="color: var(--text-muted);">⏳ মেয়াদ: {{ $p->valid_until->format('d/m/Y') }} পর্যন্ত</div>@endif
            </div>
        </div>
    @endforeach
</div>
