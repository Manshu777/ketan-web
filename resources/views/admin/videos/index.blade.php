@extends('layouts.admin')
@section('title', 'Videos')
@section('content')
    <div class="mb-6 flex justify-between gap-3">
        <form method="GET"><input name="q" value="{{ request('q') }}" class="admin-input" placeholder="Search films"><button class="btn btn-line-dark ml-2" type="submit">Search</button></form>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-gold">Add video</a>
    </div>
    <div class="divide-y divide-beige border border-beige bg-white">
        @foreach ($videos as $video)
            <div class="flex items-center justify-between gap-4 px-4 py-3">
                <div class="flex items-center gap-4">
                    <img src="{{ $video->poster() }}" alt="" class="h-16 w-24 object-cover">
                    <div>
                        <p>{{ $video->title }}</p>
                        <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ $video->video_provider }} @if($video->is_sample) · Sample @endif @unless($video->is_active) · Hidden @endunless</p>
                    </div>
                </div>
                <a href="{{ route('admin.videos.edit', $video) }}">Edit</a>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $videos->links() }}</div>
@endsection
