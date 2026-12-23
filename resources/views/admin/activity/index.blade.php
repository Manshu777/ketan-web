@extends('layouts.admin')
@section('title', 'Activity')
@section('content')
    <div class="divide-y divide-beige border border-beige bg-white">
        @foreach ($logs as $log)
            <article class="px-4 py-3 text-sm">
                <p>{{ $log->action }} <span class="text-muted">{{ $log->user?->name ?? 'System' }}</span></p>
                <p class="text-xs text-muted">{{ $log->created_at->format('d M Y H:i') }} · {{ $log->ip_address }}</p>
            </article>
        @endforeach
    </div>
    <div class="mt-6">{{ $logs->links() }}</div>
@endsection
