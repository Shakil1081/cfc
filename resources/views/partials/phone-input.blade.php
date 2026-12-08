{{-- Phone boxes: fixed "+88" prefix, digits only, saved as 01XXXXXXXXX. Add data-plain-phone to opt out. --}}
<style>
.ph-wrap{display:flex;align-items:stretch;width:100%;}
.ph-wrap .ph-pre{display:flex;align-items:center;padding:0 10px;background:#f1f5f9;border:1px solid var(--border-color,#cbd5e1);border-right:none;border-radius:8px 0 0 8px;font-weight:700;color:#334155;font-size:14px;white-space:nowrap;user-select:none;}
.ph-wrap input{border-top-left-radius:0 !important;border-bottom-left-radius:0 !important;flex:1;min-width:0;margin:0;letter-spacing:.5px;}
</style>
<script>
(function () {
    var SEL = 'input[type="tel"], input[name$="phone"], input[name="whatsapp_number"], input[name="test_number"], input[name="sender_number"]';
    function clean(v) {
        var d = String(v || '').replace(/\D+/g, '');
        if (d.indexOf('880') === 0) d = d.slice(2);          // +880 1703… → 01703…
        else if (d.length === 10 && d[0] === '1') d = '0' + d; // 1703… → 01703…
        return d.slice(0, 11);
    }
    function setup(el) {
        if (el.dataset.phReady || el.hasAttribute('data-plain-phone') || el.name === 'contact_phone') return;
        el.dataset.phReady = '1';
        el.setAttribute('inputmode', 'numeric');
        el.setAttribute('autocomplete', el.getAttribute('autocomplete') || 'tel-national');
        el.removeAttribute('pattern');
        el.maxLength = 20; // room for pasted "+880 1703-305309"; trimmed to 11 digits below
        if (!el.placeholder || /\+?88|XXX/i.test(el.placeholder)) el.placeholder = '01XXXXXXXXX';
        var wrap = document.createElement('div'); wrap.className = 'ph-wrap';
        var pre = document.createElement('span'); pre.className = 'ph-pre'; pre.textContent = '🇧🇩 +88';
        el.parentNode.insertBefore(wrap, el); wrap.appendChild(pre); wrap.appendChild(el);
        if (el.value) el.value = clean(el.value);
        el.addEventListener('input', function () {
            var c = clean(el.value);
            if (c !== el.value) el.value = c;
        });
        el.addEventListener('keypress', function (e) {
            if (e.key && e.key.length === 1 && !/\d/.test(e.key)) e.preventDefault();
        });
    }
    function run(root) { (root || document).querySelectorAll(SEL).forEach(setup); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { run(); }); else run();
    window.cfcPhoneSetup = run; // for forms added later (modals)
})();
</script>
