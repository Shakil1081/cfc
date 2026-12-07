@extends('layouts.app')

@section('title', 'সদস্য সুবিধা ও ছাড় - ' . setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব'))
@section('meta_description', setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') . '-এর সদস্যরা বিভিন্ন হাসপাতাল, ডায়াগনস্টিক সেন্টার ও প্রতিষ্ঠানে বিশেষ ছাড় পান। তালিকা দেখুন।')

@section('content')
<section class="hero-banner" style="padding: 28px 0 34px 0;">
    <div class="container hero-content">
        <h1 class="hero-title" style="font-size: 30px;">🎁 সদস্য সুবিধা ও ছাড়</h1>
        <p class="hero-subtitle">আমাদের সদস্যরা নিচের প্রতিষ্ঠানগুলোতে বিশেষ ছাড় পাবেন</p>
    </div>
</section>

<div class="container" style="margin-top: 24px; margin-bottom: 60px;">

    <!-- How to claim -->
    <div class="form-card" style="margin-top: 0; margin-bottom: 20px; padding: 14px 18px; background: #fffbeb; border: 1px solid #fde68a;">
        <strong style="color: #92400e;">ℹ ছাড় কীভাবে পাবেন?</strong>
        <span style="font-size: 13.5px; color: #78350f;">
            প্রতিষ্ঠানে আপনার <strong>{{ setting('site_name_bn', 'চন্দ্রিমা ফিটনেস ক্লাব') }}-এর সদস্য আইডি কার্ড</strong> দেখান। কার্ডের QR কোড স্ক্যান করে তারা সদস্যপদ যাচাই করতে পারবে।
        </span>
    </div>

    <!-- Category filter -->
    @if(count($usedCategories) > 1)
        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 18px;">
            <a href="{{ route('benefits') }}" class="btn btn-sm {{ request('category') ? 'btn-outline' : 'btn-primary' }}">সব</a>
            @foreach(\App\Models\Partner::CATEGORIES as $key => [$icon, $label])
                @if(in_array($key, $usedCategories))
                    <a href="{{ route('benefits', ['category' => $key]) }}" class="btn btn-sm {{ request('category') == $key ? 'btn-primary' : 'btn-outline' }}">{{ $icon }} {{ $label }}</a>
                @endif
            @endforeach
        </div>
    @endif

    @if($partners->isEmpty())
        <div class="form-card" style="text-align: center; padding: 40px;">
            <h3 style="color: var(--text-dark); margin-bottom: 8px;">শীঘ্রই আসছে</h3>
            <p style="color: var(--text-muted);">সদস্যদের জন্য ছাড়ের তালিকা খুব শীঘ্রই যুক্ত করা হবে।</p>
        </div>
    @else
        @include('partials.partner-cards', ['partners' => $partners])
    @endif

    <div class="form-card" style="margin-top: 30px; text-align: center; padding: 22px;">
        <h3 style="color: var(--primary-dark); margin-bottom: 6px;">এই সুবিধাগুলো পেতে চান?</h3>
        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 12px;">ক্লাবের সদস্য হন{{ (float) setting('membership_fee', 0) <= 0 ? ' — নিবন্ধন সম্পূর্ণ বিনামূল্যে' : '' }}।</p>
        <a href="{{ route('register') }}" class="btn btn-primary">সদস্যপদের জন্য আবেদন করুন →</a>
    </div>
</div>
@endsection
