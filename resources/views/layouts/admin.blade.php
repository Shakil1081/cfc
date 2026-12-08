<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'অ্যাডমিন প্যানেল - চন্দ্রিমা ফিটনেস ক্লাব')</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }} — অ্যাডমিন প্যানেল">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}">
    <meta property="og:title" content="অ্যাডমিন প্যানেল — {{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}">
    <meta property="og:description" content="ক্লাবের অনুমোদিত কর্মকর্তাদের জন্য সদস্য, কমিটি ও ইভেন্ট ব্যবস্থাপনা।">
    <meta property="og:image" content="{{ asset('images/og-default.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <link rel="stylesheet" href="{{ asset('css/cfclub.css') }}?v={{ time() }}">
    @yield('styles')
    @include('partials.favicon')
</head>
<body>

    <div class="admin-layout">
        
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar">
            <div>
                <div class="admin-brand">
                    <div class="brand-icon" style="width: 36px; height: 36px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 5v14M18 5v14M2 9h4M18 9h4M2 15h4M18 15h4M6 12h12"/></svg>
                    </div>
                    <div>
                        <h2>CF CLUB ADMIN</h2>
                        <span style="font-size: 11px; color: #a7f3d0;">কন্ট্রোল প্যানেল • ২০২৬</span>
                    </div>
                </div>

                <ul class="admin-nav">
                    @php($onlyEvents = auth()->user()->isOnlyEventManager())
                    @unless($onlyEvents)
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.index') ? 'active' : '' }}">
                            ড্যাশবোর্ড
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.members.index') }}" class="admin-nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                            সদস্য তালিকা ও আবেদন
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.committees.index') }}" class="admin-nav-link {{ request()->routeIs('admin.committees.*') ? 'active' : '' }}">
                            কমিটি ও পরিষদ
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.committee.applications') }}" class="admin-nav-link {{ request()->routeIs('admin.committee.applications') ? 'active' : '' }}">
                            কমিটি আবেদনসমূহ
                        </a>
                    </li>
                    @endunless
                    <li>
                        <a href="{{ route('admin.events.index') }}" class="admin-nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                            ইভেন্ট ও তহবিল
                        </a>
                    </li>
                    @unless($onlyEvents)
                    <li>
                        <a href="{{ route('admin.partners.index') }}" class="admin-nav-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
                            সদস্য ছাড় / পার্টনার
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.complaints.index') }}" class="admin-nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">
                            অভিযোগ ও মতামত
                        </a>
                    </li>
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                        <li>
                            <a href="{{ route('admin.sms.index') }}" class="admin-nav-link {{ request()->routeIs('admin.sms.*') ? 'active' : '' }}">
                                এসএমএস (SMS)
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="{{ route('admin.settings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            সাইট ও এসইও সেটিংস
                        </a>
                    </li>
                    
                    @if(auth()->user()->isSuperAdmin())
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                অ্যাডমিন ও রোল পারমিশন
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.logs.index') }}" class="admin-nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                                📋 সিস্টেম লগ (রেজিস্ট্রেশন, এরর, সিকিউরিটি)
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->isSuperAdmin())
                    <li>
                        <a href="{{ route('admin.export.csv') }}" class="admin-nav-link">
                            ডাটা এক্সপোর্ট (CSV)
                        </a>
                    </li>
                    @endif
                    <li>
                        <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                            মূল ওয়েবসাইট
                        </a>
                    </li>
                @endunless
                </ul>
            </div>

            <!-- Logged in Admin Info & Logout -->
            <div style="border-top: 1px solid rgba(255,255,255,0.15); padding-top: 16px; margin-top: 20px;">
                <div style="font-size: 13px; margin-bottom: 8px;">
                    <div style="font-weight: 700; color: #fff;">{{ auth()->user()->name }}</div>
                    <div style="font-size: 11.5px; color: #a7f3d0;">
                        {{ auth()->user()->role_badge['label_bn'] }}
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline" style="width: 100%; border-color: #f87171; color: #fee2e2;">
                        লগআউট
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="admin-main">
            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom: 20px;">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-weight:bold;">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-weight:bold;">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    // SweetAlert2 Toast Configuration for Admin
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

    // Global helper for delete confirmations
    function confirmAction(message, callback) {
        Swal.fire({
            title: 'আপনি কি নিশ্চিত?',
            text: message || 'এই কাজটি সম্পন্ন করতে চান?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#dc2626',
            confirmButtonText: 'হ্যাঁ, নিশ্চিত!',
            cancelButtonText: 'বাতিল'
        }).then((result) => {
            if (result.isConfirmed && typeof callback === 'function') {
                callback();
            }
        });
    }
    </script>
    @yield('scripts')
@include('partials.phone-input')
@include('partials.password-eye')
</body>
</html>
