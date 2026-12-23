@extends('layouts.admin')
@section('title', 'Hero')
@section('content')
    <div class="mb-6 flex justify-end"><a href="{{ route('admin.hero-slides.create') }}" class="btn btn-gold">New slide</a></div>
    <div class="border border-beige bg-white" data-sortable="{{ route('admin.hero-slides.reorder') }}">
        @foreach ($slides as $slide)
            <div class="flex items-center justify-between gap-4 border-b border-beige px-4 py-3" draggable="true" data-id="{{ $slide->id }}">
                <div class="flex items-center gap-4">
                    <img src="{{ $slide->imageUrl() }}" alt="" class="h-16 w-12 object-cover">
                    <div>
                        <p>{{ $slide->heading }}</p>
                        <p class="text-xs text-muted">{{ $slide->is_active ? 'Active' : 'Hidden' }} @if($slide->is_sample) · Sample @endif</p>
                    </div>
                </div>
                <a href="{{ route('admin.hero-slides.edit', $slide) }}">Edit</a>
            </div>
        @endforeach
    </div>
@endsection
