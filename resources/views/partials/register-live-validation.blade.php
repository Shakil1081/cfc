{{-- Live checks while typing on the registration form (same rules as the server; the server still checks everything). --}}
<style>
.lv-msg{display:block;font-size:12.5px;font-weight:600;margin-top:4px;line-height:1.4;}
.lv-msg.err{color:#dc2626;}
.lv-msg.ok{color:#059669;}
.lv-msg.warn{color:#b45309;}
.input-control.lv-ok{border-color:#10b981 !important;box-shadow:0 0 0 2px rgba(16,185,129,.12);}
.input-control.lv-bad{border-color:#ef4444 !important;box-shadow:0 0 0 2px rgba(239,68,68,.12);}
.chip-group.lv-bad{outline:2px solid #fca5a5;outline-offset:4px;border-radius:10px;}
</style>
<script>
(function () {
    var form = document.querySelector('input[name="name_bn"]') && document.querySelector('input[name="name_bn"]').form;
    if (!form) return;

    var BN = /[ঀ-৿]/;
    var MOBILE = /^01[3-9]\d{8}$/;
    function el(n) { return form.querySelector('[name="' + n + '"]'); }
    function val(n) { var e = el(n); return e ? String(e.value || '').trim() : ''; }
    function digits(v) { return String(v || '').replace(/\D+/g, ''); }

    // Returns [state, message]: state 'err' blocks submit, 'warn' only advises, 'ok' shows a tick, '' shows nothing
    var rules = {
        name_bn: function (v) {
            if (!v) return ['err', 'বাংলায় পূর্ণ নাম লিখুন।'];
            if (!BN.test(v)) return ['err', 'নামটি বাংলা অক্ষরে লিখুন।'];
            if (v.length < 3) return ['err', 'পূর্ণ নাম লিখুন।'];
            return ['ok', ''];
        },
        name_en: function (v) {
            if (!v) return ['err', 'ইংরেজিতে পূর্ণ নাম লিখুন (Full name in English).'];
            if (BN.test(v)) return ['err', 'এই ঘরে ইংরেজি অক্ষরে লিখুন (English letters only).'];
            if (!/^[A-Za-z][A-Za-z .'\-()]*$/.test(v)) return ['err', 'শুধু ইংরেজি অক্ষর, স্পেস ও ডট (.) ব্যবহার করুন।'];
            if (v.length < 3) return ['err', 'পূর্ণ নাম লিখুন।'];
            return ['ok', ''];
        },
        dob: function (v) {
            if (!v) return ['err', 'জন্ম তারিখ দিন।'];
            var d = new Date(v + 'T00:00:00'), now = new Date();
            if (isNaN(d)) return ['err', 'সঠিক তারিখ দিন।'];
            if (d >= now) return ['err', 'জন্ম তারিখ আজকের আগের হতে হবে।'];
            if (d < new Date('1920-01-02')) return ['err', 'সঠিক জন্ম সাল দিন।'];
            var age = now.getFullYear() - d.getFullYear() - ((now.getMonth() < d.getMonth() || (now.getMonth() === d.getMonth() && now.getDate() < d.getDate())) ? 1 : 0);
            if (age < 8) return ['warn', 'বয়স ' + age + ' বছর — তারিখটি ঠিক আছে কি না দেখে নিন।'];
            return ['ok', 'বয়স: ' + age + ' বছর'];
        },
        phone: function (v) {
            v = digits(v);
            if (!v) return ['err', 'মোবাইল নম্বর দিন।'];
            if (v.length < 11) return ['err', '১১ সংখ্যার মোবাইল নম্বর দিন (এখন ' + v.length + ' সংখ্যা)।'];
            if (!MOBILE.test(v)) return ['err', 'সঠিক নম্বর দিন — 013 থেকে 019 দিয়ে শুরু।'];
            return ['ok', ''];
        },
        emergency_contact_phone: function (v) {
            v = digits(v);
            if (!v) return ['err', 'জরুরী যোগাযোগের মোবাইল নম্বর দিন।'];
            if (v.length < 11) return ['err', '১১ সংখ্যার মোবাইল নম্বর দিন (এখন ' + v.length + ' সংখ্যা)।'];
            if (!MOBILE.test(v)) return ['err', 'সঠিক নম্বর দিন — 013 থেকে 019 দিয়ে শুরু।'];
            if (v === digits(val('phone'))) return ['err', 'নিজের নম্বর নয় — পরিবারের অন্য কারো নম্বর দিন।'];
            return ['ok', ''];
        },
        emergency_contact_person: function (v) { return v ? ['ok', ''] : ['err', 'জরুরী যোগাযোগের ব্যক্তির নাম লিখুন।']; },
        emergency_contact_relation: function (v) { return v ? ['ok', ''] : ['err', 'সম্পর্ক বাছাই করুন বা লিখুন।']; },
        present_address: function (v) {
            if (!v) return ['err', 'বর্তমান ঠিকানা লিখুন।'];
            if (v.length < 6) return ['err', 'পূর্ণ ঠিকানা লিখুন (এলাকা, রোড/বাসা)।'];
            return ['ok', ''];
        },
        email: function (v) {
            if (!v) return ['', ''];
            return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? ['ok', ''] : ['err', 'সঠিক ই-মেইল দিন (যেমন: name@gmail.com), অথবা ঘরটি খালি রাখুন।'];
        },
        nid_passport: function (v) {
            if (!v) return ['', ''];
            var d = digits(v);
            if (/^\d+$/.test(v.replace(/[\s-]/g, ''))) {
                return [10, 13, 17].indexOf(d.length) >= 0 ? ['ok', ''] : ['warn', 'জাতীয় পরিচয়পত্র নম্বর সাধারণত ১০, ১৩ বা ১৭ সংখ্যার হয় (এখন ' + d.length + ')।'];
            }
            return /^[A-Za-z]{1,2}\d{6,8}$/.test(v.replace(/\s/g, '')) ? ['ok', ''] : ['warn', 'পাসপোর্ট নম্বর হলে যেমন: A01234567'];
        },
        captcha: function (v) { return v === '' ? ['err', 'নিরাপত্তা প্রশ্নের উত্তর লিখুন।'] : (/^\d+$/.test(v) ? ['', ''] : ['err', 'শুধু সংখ্যা লিখুন।']); }
    };

    // Choices that must be picked (radio groups)
    var groups = {
        tshirt_size: 'টি-শার্ট সাইজ বাছাই করুন।',
        gender: 'লিঙ্গ বাছাই করুন।'
    };

    function msgBox(anchor) {
        var box = anchor.parentNode.querySelector(':scope > .lv-msg');
        if (!box) {
            box = document.createElement('span');
            box.className = 'lv-msg';
            anchor.insertAdjacentElement('afterend', box);
        }
        return box;
    }
    function anchorFor(input) {
        // phone boxes are wrapped with the +88 prefix; put the message under the whole box
        var w = input.closest('.ph-wrap') || input.closest('.pw-wrap');
        return w || input;
    }
    function show(input, res) {
        var state = res[0], text = res[1];
        var box = msgBox(anchorFor(input));
        box.className = 'lv-msg' + (state ? ' ' + state : '');
        box.textContent = text ? (state === 'ok' ? '✓ ' : state === 'err' ? '⚠️ ' : 'ℹ️ ') + text : '';
        input.classList.toggle('lv-ok', state === 'ok');
        input.classList.toggle('lv-bad', state === 'err');
        if (state !== 'err') input.classList.remove('is-invalid');
    }
    function check(name, force) {
        var input = el(name);
        if (!input || !rules[name]) return true;
        if (!force && !input.dataset.lvTouched) return true;
        var res = rules[name](String(input.value || '').trim());
        show(input, res);
        return res[0] !== 'err';
    }
    function checkGroup(name) {
        var first = form.querySelector('input[name="' + name + '"]');
        if (!first) return true;
        var ok = !!form.querySelector('input[name="' + name + '"]:checked');
        var grp = first.closest('.chip-group') || first.parentNode;
        grp.classList.toggle('lv-bad', !ok);
        var box = msgBox(grp);
        box.className = 'lv-msg' + (ok ? '' : ' err');
        box.textContent = ok ? '' : '⚠️ ' + groups[name];
        return ok;
    }

    Object.keys(rules).forEach(function (name) {
        var input = el(name);
        if (!input) return;
        var t;
        input.addEventListener('input', function () {
            clearTimeout(t);
            t = setTimeout(function () {
                // start showing errors once the person has typed a little (or left the field)
                if (String(input.value || '').trim().length >= 2 || input.dataset.lvTouched) { input.dataset.lvTouched = '1'; check(name); }
                if (name === 'phone' && el('emergency_contact_phone') && el('emergency_contact_phone').dataset.lvTouched) check('emergency_contact_phone');
            }, 250);
        });
        input.addEventListener('change', function () { input.dataset.lvTouched = '1'; check(name); });
        input.addEventListener('blur', function () {
            if (String(input.value || '').trim() !== '' || input.required) { input.dataset.lvTouched = '1'; check(name); }
        });
        if (String(input.value || '').trim() !== '') { input.dataset.lvTouched = '1'; check(name); } // after a server error
    });
    Object.keys(groups).forEach(function (name) {
        form.querySelectorAll('input[name="' + name + '"]').forEach(function (r) { r.addEventListener('change', function () { checkGroup(name); }); });
    });

    // On submit: check everything, stop and scroll to the first problem
    form.addEventListener('submit', function (e) {
        var firstBad = null;
        Object.keys(rules).forEach(function (name) {
            var input = el(name);
            if (!input) return;
            input.dataset.lvTouched = '1';
            if (!check(name, true) && !firstBad) firstBad = anchorFor(input);
        });
        Object.keys(groups).forEach(function (name) {
            if (!checkGroup(name) && !firstBad) {
                var f = form.querySelector('input[name="' + name + '"]');
                firstBad = f.closest('.chip-group') || f;
            }
        });
        if (firstBad) {
            e.preventDefault();
            e.stopImmediatePropagation();
            firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
            var focusEl = firstBad.querySelector ? (firstBad.querySelector('input,textarea,select') || firstBad) : firstBad;
            if (focusEl.focus) setTimeout(function () { focusEl.focus({ preventScroll: true }); }, 400);
        }
    }, true);
})();
</script>
