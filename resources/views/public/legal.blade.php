@extends('layouts.site')

@section('meta')
    <x-seo :title="$page?->title ?: 'Information'" :description="$page?->meta_description" />
@endsection

@section('content')
    <article class="bg-ivory px-5 pb-24 pt-36 sm:px-8">
        <div class="mx-auto max-w-3xl">
            <p class="eyebrow">Information</p>
            <h1 class="title mt-4">{{ $page->title ?? 'Page' }}</h1>
            <div class="mt-8 space-y-5 text-base leading-8 text-ink/75">
                {!! nl2br(e($page?->content('body', 'This page can be edited from the admin settings.'))) !!}
            </div>
        </div>
    </article>
@endsection
