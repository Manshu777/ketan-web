@extends('layouts.admin')
@section('title', 'Services')
@section('content')
    <div class="mb-6 flex justify-end"><a class="btn btn-gold" href="{{ route('admin.services.create') }}">New service</a></div>
    <div class="divide-y divide-beige border border-beige bg-white">
        @foreach ($services as $service)
            <a class="flex items-center justify-between px-4 py-3" href="{{ route('admin.services.edit', $service) }}"><span>{{ $service->title }}</span><span class="text-xs text-muted">{{ $service->is_active ? 'Visible' : 'Hidden' }}</span></a>
        @endforeach
    </div>
@endsection
