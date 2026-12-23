@extends('layouts.admin')
@section('title', 'Testimonials')
@section('content')
    <div class="mb-6 flex justify-end"><a class="btn btn-gold" href="{{ route('admin.testimonials.create') }}">New testimonial</a></div>
    <div class="divide-y divide-beige border border-beige bg-white">
        @foreach ($testimonials as $testimonial)
            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="block px-4 py-4">
                <span class="font-medium">{{ $testimonial->client_name }}</span>
                @if ($testimonial->is_sample)<span class="ml-2 text-[0.65rem] uppercase tracking-[0.14em] text-gold">Sample</span>@endif
                <p class="mt-1 text-sm text-muted">{{ \Illuminate\Support\Str::limit($testimonial->review, 140) }}</p>
            </a>
        @endforeach
    </div>
@endsection
