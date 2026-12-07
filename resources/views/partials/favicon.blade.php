{{-- Favicon: the one uploaded in Admin → Settings, otherwise the built-in CF icon. --}}
@php
    $favPath = setting('site_favicon');
    $favExt = $favPath ? strtolower(pathinfo($favPath, PATHINFO_EXTENSION)) : null;
    $favType = ['ico' => 'image/x-icon', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'svg' => 'image/svg+xml', 'webp' => 'image/webp'][$favExt] ?? 'image/png';
    $v = @filemtime(public_path('images/favicon-32.png')) ?: '1';
@endphp
@if($favPath)
    <link rel="icon" type="{{ $favType }}" href="{{ storage_asset($favPath) }}">
    <link rel="apple-touch-icon" href="{{ storage_asset($favPath) }}">
@else
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}?v={{ $v }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v={{ $v }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}?v={{ $v }}">
@endif
<meta name="theme-color" content="#059669">
