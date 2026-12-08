{{-- Registration success: animated tick, cards sliding in, one short confetti burst (light enough for phones). --}}
<style>
.sx-tick{width:110px;height:110px;margin:0 auto 18px;border-radius:50%;background:#ecfdf5;animation:sxPop .55s cubic-bezier(.2,1.6,.4,1) both;}
.sx-tick svg{display:block}
.sx-ring{stroke-dasharray:330;stroke-dashoffset:330;animation:sxDraw .7s ease-out .15s forwards;transform-origin:center;transform:rotate(-90deg)}
.sx-check{stroke-dasharray:80;stroke-dashoffset:80;animation:sxDraw .45s ease-out .75s forwards}
.sx-tick.sx-pulse{animation:sxPop .55s cubic-bezier(.2,1.6,.4,1) both, sxPulse 1.6s ease-out 1.2s 2}
.sx-up{opacity:0;transform:translateY(16px);animation:sxUp .6s ease-out var(--d,.5s) forwards}
@keyframes sxPop{0%{transform:scale(.3);opacity:0}100%{transform:scale(1);opacity:1}}
@keyframes sxDraw{to{stroke-dashoffset:0}}
@keyframes sxUp{to{opacity:1;transform:none}}
@keyframes sxPulse{0%{box-shadow:0 0 0 0 rgba(16,185,129,.45)}100%{box-shadow:0 0 0 22px rgba(16,185,129,0)}}
#sxConfetti{position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:9999}
@media (max-width:560px){
  .sx-main{padding:32px 18px !important}
  .sx-grid{grid-template-columns:1fr !important;gap:12px !important}
  .sx-main h2{font-size:23px !important}
  .sx-main{overflow-wrap:anywhere}
  .sx-main .btn{white-space:normal;width:100%;justify-content:center;text-align:center}
}
@media (prefers-reduced-motion:reduce){
  .sx-tick,.sx-up,.sx-ring,.sx-check{animation:none !important;opacity:1 !important;transform:none !important;stroke-dashoffset:0 !important}
}
</style>
<canvas id="sxConfetti" aria-hidden="true"></canvas>
<script>
(function () {
    var tick = document.querySelector('.sx-tick'); if (tick) tick.classList.add('sx-pulse');
    var c = document.getElementById('sxConfetti');
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { c.remove(); return; }
    // celebrate once per application, not again on every reload
    var key = 'cfc_celebrated_' + @json($formId);
    try { if (sessionStorage.getItem(key)) { c.remove(); return; } sessionStorage.setItem(key, '1'); } catch (e) {}
    if (navigator.vibrate) { try { navigator.vibrate([60, 40, 60]); } catch (e) {} }

    var ctx = c.getContext('2d'), dpr = Math.min(window.devicePixelRatio || 1, 2), W, H;
    function size() { W = window.innerWidth; H = window.innerHeight; c.width = W * dpr; c.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
    size(); window.addEventListener('resize', size);
    var colors = ['#059669', '#10b981', '#fbbf24', '#f59e0b', '#ffffff', '#34d399', '#fde68a'];
    var n = W < 600 ? 90 : 150, parts = [];
    for (var i = 0; i < n; i++) {
        var left = i % 2 === 0;
        parts.push({
            x: left ? -10 : W + 10, y: H * (0.55 + Math.random() * 0.3),
            vx: (left ? 1 : -1) * (4 + Math.random() * 7), vy: -(9 + Math.random() * 9),
            w: 6 + Math.random() * 6, h: 8 + Math.random() * 8, r: Math.random() * Math.PI, vr: (Math.random() - .5) * .35,
            col: colors[(Math.random() * colors.length) | 0], round: Math.random() < .3
        });
    }
    var start;
    function frame(t) {
        start = start || t;
        var el = t - start, alive = false;
        ctx.clearRect(0, 0, W, H);
        parts.forEach(function (p) {
            p.vy += 0.32; p.vx *= 0.985; p.x += p.vx; p.y += p.vy; p.r += p.vr;
            if (p.y < H + 30) alive = true;
            ctx.save(); ctx.globalAlpha = Math.max(0, 1 - el / 4200);
            ctx.translate(p.x, p.y); ctx.rotate(p.r); ctx.fillStyle = p.col;
            if (p.round) { ctx.beginPath(); ctx.arc(0, 0, p.w / 2, 0, 6.283); ctx.fill(); }
            else ctx.fillRect(-p.w / 2, -p.h / 2, p.w, p.h * Math.abs(Math.cos(p.r)) + 1);
            ctx.restore();
        });
        if (alive && el < 4500) requestAnimationFrame(frame); else c.remove();
    }
    setTimeout(function () { requestAnimationFrame(frame); }, 700);
})();
</script>
