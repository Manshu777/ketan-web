@props(['title' => null, 'description' => null, 'image' => null, 'canonical' => null])

@php
    $site = $site ?? app(\App\Support\Site::class);
    $siteName = $site->name();
    $pageTitle = $title ?: $site->get('seo_title', $siteName);
    $fullTitle = $pageTitle === $siteName ? $siteName : $pageTitle.' — '.$siteName;
    $summary = $description ?: $site->get('seo_description');
    $shareImage = $image ?: ($site->get('seo_image') ? $site->asset($site->get('seo_image')) : null);
    $url = $canonical ?: url()->current();
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $summary }}">
<link rel="canonical" href="{{ $url }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $summary }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:type" content="website">
@if ($shareImage)
    <meta property="og:image" content="{{ $shareImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ $shareImage }}">
@else
    <meta name="twitter:card" content="summary">
@endif
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $summary }}">
@if ($site->searchConsoleToken())
    <meta name="google-site-verification" content="{{ $site->searchConsoleToken() }}">
@endif
