@extends('layouts.site')

@section('meta')
    <x-seo title="Restricted" />
@endsection

@section('content')
    <section class="flex min-h-[70svh] items-end bg-ink px-5 pb-20 pt-36 text-ivory">
        <div>
            <p class="eyebrow">403</p>
            <h1 class="title mt-4 text-ivory">This area is private.</h1>
            <a href="{{ route('home') }}" class="btn btn-line mt-8">Return home</a>
        </div>
    </section>
@endsection
