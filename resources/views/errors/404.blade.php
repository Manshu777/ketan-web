@extends('layouts.site')

@section('meta')
    <x-seo title="Page not found" description="The page you requested is not part of the Ketan Grover Photography website." />
@endsection

@section('content')
    <section class="flex min-h-[80svh] items-end bg-ink px-5 pb-20 pt-36 text-ivory sm:px-8">
        <div>
            <p class="eyebrow">404</p>
            <h1 class="display mt-4 text-ivory">This frame is empty.</h1>
            <p class="mt-5 max-w-md text-ivory/70">The page you were looking for has moved or never existed.</p>
            <a href="{{ route('home') }}" class="btn btn-gold mt-8">Return home</a>
        </div>
    </section>
@endsection
