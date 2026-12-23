@extends('layouts.site')

@php
    $heroSlide = $slides->first();
    $heroImage = $heroSlide?->imageUrl() ?? asset('brand/ketan-grover-owner.png');
@endphp

@section('meta')
    <x-seo :title="$site->get('seo_title')" :description="$site->get('seo_description')" :image="$heroImage" />
@endsection

@push('head')
    <link rel="preload" as="image" href="{{ $heroImage }}" fetchpriority="high">
@endpush

@section('content')
    @forelse ($sections->sortBy('sort_order') as $section)
        @continue(! $section->is_enabled)
        @includeIf('public.home.sections.'.$section->key)
    @empty
        @include('public.home.sections.hero')
    @endforelse
@endsection
