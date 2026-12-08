{{-- 👁 show/hide button on every password box --}}
<style>
.pw-wrap{position:relative;display:block;width:100%;}
.pw-wrap input{padding-right:44px !important;width:100%;}
.pw-eye{position:absolute;right:6px;top:50%;transform:translateY(-50%);border:none;background:transparent;cursor:pointer;font-size:18px;line-height:1;padding:6px;border-radius:6px;color:#64748b;}
.pw-eye:hover{background:#f1f5f9;}
</style>
<script>
(function () {
    function setup(el) {
        if (el.dataset.pwReady) return;
        el.dataset.pwReady = '1';
        var wrap = document.createElement('span'); wrap.className = 'pw-wrap';
        el.parentNode.insertBefore(wrap, el); wrap.appendChild(el);
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'pw-eye'; b.textContent = '👁'; b.title = 'পাসওয়ার্ড দেখুন';
        b.setAttribute('aria-label', 'পাসওয়ার্ড দেখুন / লুকান');
        b.addEventListener('click', function () {
            var show = el.type === 'password';
            el.type = show ? 'text' : 'password';
            b.textContent = show ? '🙈' : '👁';
            b.title = show ? 'পাসওয়ার্ড লুকান' : 'পাসওয়ার্ড দেখুন';
        });
        wrap.appendChild(b);
    }
    function run() { document.querySelectorAll('input[type="password"]').forEach(setup); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
</script>
