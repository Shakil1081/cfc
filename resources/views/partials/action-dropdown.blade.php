{{-- Row action menu for admin tables: <details class="act-dd"><summary>…</summary><div class="act-menu">links / forms</div></details> --}}
<style>
.act-dd{display:inline-block;position:relative;text-align:left}
.act-dd>summary{list-style:none;cursor:pointer;user-select:none}
.act-dd>summary::-webkit-details-marker{display:none}
.act-menu{position:fixed;z-index:1000;min-width:170px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.14);padding:6px}
.act-menu a,.act-menu button{display:block;width:100%;padding:9px 12px;border-radius:7px;font-size:14px;color:#1f2937;text-decoration:none;background:none;border:0;text-align:left;cursor:pointer;font-family:inherit}
.act-menu a:hover,.act-menu button:hover{background:#f3f4f6}
.act-menu form{margin:0;border-top:1px solid #f1f1f1;margin-top:4px;padding-top:4px}
.act-menu .act-del{color:#dc2626;font-weight:600}
.act-menu .act-del:hover{background:#fef2f2}
</style>
<script>
// Action dropdown: place the menu under its button (fixed, so the table never cuts it off), one open at a time.
// Listens on the document, so it works for rows added anywhere on the page.
(function () {
    if (window.__actDd) return; window.__actDd = true;
    function place(d) {
        var m = d.querySelector('.act-menu'), r = d.querySelector('summary').getBoundingClientRect();
        m.style.visibility = 'hidden';
        var h = m.offsetHeight, w = m.offsetWidth;
        var top = (r.bottom + h + 8 > window.innerHeight) ? r.top - h - 4 : r.bottom + 4;
        m.style.top = Math.max(8, top) + 'px';
        m.style.left = Math.max(8, Math.min(r.right - w, window.innerWidth - w - 8)) + 'px';
        m.style.visibility = '';
    }
    function closeAll(except) { document.querySelectorAll('.act-dd[open]').forEach(function (o) { if (o !== except) o.open = false; }); }
    document.addEventListener('toggle', function (e) {
        var d = e.target;
        if (!d.classList || !d.classList.contains('act-dd') || !d.open) return;
        closeAll(d); place(d);
    }, true);
    document.addEventListener('click', function (e) { closeAll(e.target.closest ? e.target.closest('.act-dd') : null); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(null); });
    window.addEventListener('scroll', function (e) { if (!(e.target.closest && e.target.closest('.act-menu'))) closeAll(null); }, true);
})();
</script>
