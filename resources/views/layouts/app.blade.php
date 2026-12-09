<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', setting('meta_title', 'চন্দ্রিমা ফিটনেস ক্লাব — সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন'))</title>
    
    @php
        // Section values arrive HTML-escaped; decode so {{ }} below doesn't escape twice
        $yield = fn ($name) => html_entity_decode(trim($__env->yieldContent($name)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $siteName = setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব');
        $metaTitle = $yield('title') ?: setting('meta_title', 'চন্দ্রিমা ফিটনেস ক্লাব — সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন');
        $metaDesc = $yield('meta_description') ?: setting('meta_description', 'চন্দ্রিমা ফিটনেস ক্লাব — সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন। বিনামূল্যে অনলাইন সদস্যপদ নিবন্ধন, সদস্য তালিকা, কমিটি, ইভেন্ট ও সদস্য ছাড় সুবিধা।');
        $metaDesc = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($metaDesc))), 200);
        // Share image: page's own (e.g. event banner) → admin's share image → built-in 1200×630 card
        $usingDefaultImage = false;
        $metaImage = $yield('og_image') ?: (setting('og_image') ? storage_asset(setting('og_image')) : null);
        if (!$metaImage) {
            $metaImage = asset('images/og-default.png');
            $usingDefaultImage = true;
        }
        $metaType = $yield('og_type') ?: 'website';
        $robots = $yield('robots') ?: 'index, follow';
        $canonical = url()->current();

        // WhatsApp: number from Admin → Settings, cleaned to 8801XXXXXXXXX for wa.me
        $waDigits = preg_replace('/\D+/', '', (string) setting('whatsapp_number', ''));
        if (str_starts_with($waDigits, '01')) { $waDigits = '88' . $waDigits; }
        $waLink = strlen($waDigits) >= 11
            ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('আসসালামু আলাইকুম, ' . setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') . ' সম্পর্কে জানতে চাই।')
            : null;
    @endphp

    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="{{ setting('meta_keywords', 'CF Club, চন্দ্রিমা ফিটনেস ক্লাব, ফিটনেস ক্লাব ঢাকা, মোহাম্মদপুর, রানিং ক্লাব, সকালের ব্যায়াম') }}">
    <meta name="author" content="{{ setting('meta_author', 'CF Club Executive Committee') }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical }}">

    <!-- Open Graph (Facebook, WhatsApp, Messenger, LinkedIn) -->
    <meta property="og:type" content="{{ $metaType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="bn_BD">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    @if($metaImage)
        <meta property="og:image" content="{{ $metaImage }}">
        <meta property="og:image:secure_url" content="{{ $metaImage }}">
        <meta property="og:image:alt" content="{{ $metaTitle }}">
        @if($usingDefaultImage)
            <meta property="og:image:type" content="image/png">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
        @endif
    @endif
    @if(setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub'))
        <meta property="article:publisher" content="{{ setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub') }}">
    @endif
    @yield('og_extra')

    <!-- Twitter / X -->
    <meta name="twitter:card" content="{{ $metaImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    @if($metaImage)
        <meta name="twitter:image" content="{{ $metaImage }}">
    @endif

    <!-- Favicon -->
    @include('partials.favicon')

    <link rel="stylesheet" href="{{ asset('css/cfclub.css') }}?v={{ time() }}">
    @yield('styles')
</head>
<body>

    <!-- Top Community Notice Ticker Bar -->
    <div class="notice-bar">
        <div class="container notice-wrap">
            <span class="notice-badge">ক্লাব নোটিশ</span>
            <div class="notice-text">
                {{ setting('tagline_bn', 'সুস্থ দেহ প্রশান্ত মন, কর্মব্যস্ত সুখী জীবন') }} • {{ setting('address_bn', 'গ্রীন সিটি, মোহাম্মদপুর, ঢাকা') }}
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="navbar">
        <div class="container nav-wrap">
            <a href="{{ route('home') }}" class="brand-logo">
                @if(setting('site_logo'))
                    <img src="{{ storage_asset(setting('site_logo')) }}" alt="Logo" style="height: 38px; width: auto; object-fit: contain; margin-right: 8px;">
                @else
                    <div class="brand-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 5v14M18 5v14M2 9h4M18 9h4M2 15h4M18 15h4M6 12h12"/></svg>
                    </div>
                @endif
                <div class="brand-text">
                    <h1 style="letter-spacing: 0; line-height: 1.3;">{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}</h1>
                    <span>{{ setting('site_name_en', 'Chandrima Fitness Club') }} • ঢাকা</span>
                </div>
            </a>

            <!-- Mobile Hamburger Toggle -->
            <button class="mobile-nav-toggle" onclick="toggleMobileNav()" aria-label="Toggle navigation">
                ☰
            </button>
            
            <ul class="nav-links" id="mainNavLinks">
                <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') || request()->routeIs('register') ? 'active' : '' }}">আবেদন ফরম</a></li>
                <li><a href="{{ route('benefits') }}" class="nav-link {{ request()->routeIs('benefits') ? 'active' : '' }}">🎁 সদস্য সুবিধা</a></li>
                <li><a href="{{ route('members.directory') }}" class="nav-link {{ request()->routeIs('members.directory') ? 'active' : '' }}">সদস্য তালিকা</a></li>
                <li><a href="{{ route('events.index') }}" class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">🏃 ইভেন্ট</a></li>
                <li><a href="{{ route('committees.index') }}" class="nav-link {{ request()->routeIs('committees.index') ? 'active' : '' }}">কমিটি</a></li>
                <li><a href="{{ route('guidelines') }}" class="nav-link {{ request()->routeIs('guidelines') ? 'active' : '' }}">নির্দেশিকা</a></li>
                <li><a href="{{ route('status.check') }}" class="nav-link {{ request()->routeIs('status.check') ? 'active' : '' }}">স্ট্যাটাস যাচাই</a></li>
                <li><a href="{{ route('complaints.index') }}" class="nav-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}">অভিযোগ / মতামত</a></li>
                @if(setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub'))
                    <li><a href="{{ setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub') }}" target="_blank" rel="noopener" class="nav-link" title="ফেসবুক পেজ" aria-label="Facebook" style="color: #1877f2; display: inline-flex; align-items: center; gap: 6px;"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.96.93-1.96 1.88v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07z"/></svg><span class="fb-nav-text">ফেসবুক</span></a></li>
                @endif
                
                @auth
                    @if(auth()->user()->isAdmin() || auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin') || auth()->user()->hasRole('verifier'))
                        <li><a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm">অ্যাডমিন প্যানেল</a></li>
                    @else
                        <li><a href="{{ route('member.dashboard') }}" class="btn btn-primary btn-sm">আমার ড্যাশবোর্ড</a></li>
                    @endif
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm" style="border-color: #ef4444; color: #dc2626; width: 100%;">লগআউট</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="btn btn-primary btn-sm" style="width: 100%;">লগইন</a></li>
                @endauth
            </ul>
        </div>
    </header>

    <!-- Content Area -->
    <main>
        @if(session('success') && !request()->routeIs('registration.success', 'committee.apply.success'))
            <div class="container" style="margin-top: 16px;">
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-weight:bold;font-size:18px;">&times;</button>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="container" style="margin-top: 16px;">
                <div class="alert alert-warning">
                    <span>{{ session('info') }}</span>
                    <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-weight:bold;font-size:18px;">&times;</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container" style="margin-top: 16px;">
                <div class="alert alert-danger">
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-weight:bold;font-size:18px;">&times;</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>{{ setting('site_name_en', 'Chandrima Fitness Club') }} ({{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }})</h3>
                    <p style="color: #94a3b8; font-size: 13.5px; margin-bottom: 12px; line-height: 1.5;">
                        {{ setting('about_short', 'একটি সম্পূর্ণ স্বেচ্ছাসেবী ও কমিউনিটি ভিত্তিক সকালের ফিটনেস ক্লাব। নিয়মিত ব্যায়াম, সুস্থ জীবনযাপন এবং সামাজিক সম্প্রীতি গড়ে তোলাই আমাদের লক্ষ্য।') }}
                    </p>
                    <p style="color: #cbd5e1; font-weight: 500; font-size: 13px;">
                        {{ setting('address_bn', 'এভিনিউ-০১, গ্রীন সিটি, মোহাম্মদপুর, ঢাকা-১২০৭') }}
                    </p>
                    @if(setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub'))
                        <a href="{{ setting('facebook_url', 'https://www.facebook.com/ChandrimaFitnessClub') }}" target="_blank" rel="noopener" aria-label="Facebook"
                           style="display: inline-flex; align-items: center; gap: 8px; margin-top: 12px; background: #1877f2; color: #fff; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13.5px; text-decoration: none;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.96.93-1.96 1.88v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07z"/></svg> ফেসবুক পেজে যুক্ত থাকুন
                        </a>
                    @endif
                    @if($waLink)
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" aria-label="WhatsApp"
                           style="display: inline-flex; align-items: center; gap: 8px; margin-top: 12px; margin-left: 6px; background: #25d366; color: #fff; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13.5px; text-decoration: none;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.8h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.98 1-3.63-.24-.37a9.8 9.8 0 0 1-1.5-5.22c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.03 6.95 2.88a9.77 9.77 0 0 1 2.88 6.96c0 5.42-4.41 9.83-9.84 9.83zm8.37-18.2A11.76 11.76 0 0 0 12.05.13C5.5.13.17 5.46.17 12c0 2.09.55 4.13 1.59 5.93L.07 24l6.22-1.63a11.8 11.8 0 0 0 5.76 1.47h.01c6.55 0 11.87-5.33 11.88-11.88a11.8 11.8 0 0 0-3.52-8.4z"/></svg> হোয়াটসঅ্যাপে মেসেজ দিন
                        </a>
                    @endif
                    @if(setting('contact_phone'))
                        <p style="color: #a7f3d0; font-size: 12.5px; margin-top: 6px;">
                            হেল্পলাইন: {{ setting('contact_phone') }} {{ setting('contact_email') ? '• ' . setting('contact_email') : '' }}
                        </p>
                    @endif
                </div>

                <div>
                    <h4 style="color: #fff; margin-bottom: 12px; font-size: 15px;">গুরুত্বপূর্ণ লিংক</h4>
                    <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px;">
                        <li><a href="{{ route('home') }}" style="color: #94a3b8;">সদস্যপদ রেজিস্ট্রেশন</a></li>
                        <li><a href="{{ route('benefits') }}" style="color: #94a3b8;">সদস্য সুবিধা ও ছাড়</a></li>
                        <li><a href="{{ route('members.directory') }}" style="color: #94a3b8;">সদস্য তালিকা</a></li>
                        <li><a href="{{ route('events.index') }}" style="color: #94a3b8;">ইভেন্ট</a></li>
                        <li><a href="{{ route('committees.index') }}" style="color: #94a3b8;">কমিটি</a></li>
                        <li><a href="{{ route('guidelines') }}" style="color: #94a3b8;">নিয়ম ও নিরাপত্তা নির্দেশিকা</a></li>
                        <li><a href="{{ route('status.check') }}" style="color: #94a3b8;">সদস্যপদ স্ট্যাটাস যাচাই</a></li>
                        <li><a href="{{ route('complaints.index') }}" style="color: #94a3b8;">অভিযোগ ও পরামর্শ বক্স</a></li>
                        <li><a href="{{ route('login') }}" style="color: #94a3b8;">সদস্য / অ্যাডমিন লগইন</a></li>
                    </ul>
                </div>

                <div>
                    <h4 style="color: #fff; margin-bottom: 12px; font-size: 15px;">ক্লাব শিফট ও সময়</h4>
                    <div style="font-size: 13px; color: #94a3b8; display: flex; flex-direction: column; gap: 6px;">
                        <div><strong>সকাল:</strong> {{ setting('shift_morning', '৬:০০ - ১০:০০') }}</div>
                        <div><strong>দুপুর (লেডিস):</strong> {{ setting('shift_ladies', '১২:০০ - ৪:০০') }}</div>
                        <div><strong>বিকাল/সন্ধ্যা:</strong> {{ setting('shift_evening', '৫:০০ - ১০:০০') }}</div>
                        <div><strong>রাত্রি:</strong> {{ setting('shift_night', '১০:০০ - ১২:০০') }}</div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>© {{ date('Y') }} {{ setting('site_name_en', 'Chandrima Fitness Club') }}. সর্বস্বত্ব সংরক্ষিত।</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function toggleMobileNav() {
        const nav = document.getElementById('mainNavLinks');
        nav.classList.toggle('show');
    }

    // SweetAlert2 Toast Configuration
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    @if(session('success'))
        Toast.fire({
            icon: 'success',
            title: @json(session('success'))
        });
    @endif

    @if(session('info'))
        Toast.fire({
            icon: 'info',
            title: @json(session('info'))
        });
    @endif

    @if(session('warning'))
        Toast.fire({
            icon: 'warning',
            title: @json(session('warning'))
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'ত্রুটি',
            text: @json(session('error')),
            confirmButtonColor: '#059669',
            confirmButtonText: 'ঠিক আছে'
        });
    @endif
    </script>
    @yield('scripts')
    @if($waLink)
        <!-- Floating WhatsApp chat button -->
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="wa-float" aria-label="হোয়াটসঅ্যাপে মেসেজ দিন" title="হোয়াটসঅ্যাপে মেসেজ দিন">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.8h-.01a9.8 9.8 0 0 1-5-1.37l-.36-.21-3.72.98 1-3.63-.24-.37a9.8 9.8 0 0 1-1.5-5.22c0-5.42 4.41-9.83 9.84-9.83 2.63 0 5.1 1.03 6.95 2.88a9.77 9.77 0 0 1 2.88 6.96c0 5.42-4.41 9.83-9.84 9.83zm8.37-18.2A11.76 11.76 0 0 0 12.05.13C5.5.13.17 5.46.17 12c0 2.09.55 4.13 1.59 5.93L.07 24l6.22-1.63a11.8 11.8 0 0 0 5.76 1.47h.01c6.55 0 11.87-5.33 11.88-11.88a11.8 11.8 0 0 0-3.52-8.4z"/></svg>
        </a>
        <style>
            .wa-float{position:fixed;right:18px;bottom:18px;z-index:900;width:56px;height:56px;border-radius:50%;background:#25d366;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 18px rgba(0,0,0,.25);transition:transform .15s;}
            .wa-float:hover{transform:scale(1.08);color:#fff;}
            @media print{.wa-float{display:none;}}
        </style>
    @endif
@include('partials.phone-input')
@include('partials.password-eye')
</body>
</html>
