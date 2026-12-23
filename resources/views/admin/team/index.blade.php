@extends('layouts.admin')
@section('title', 'Team')
@section('content')
    <div class="mb-6 flex justify-between"><p class="text-sm text-muted">The public About page hides this section until a member is published.</p><a class="btn btn-gold" href="{{ route('admin.team.create') }}">Add member</a></div>
    <div class="divide-y divide-beige border border-beige bg-white">
        @forelse ($members as $member)
            <a class="block px-4 py-3" href="{{ route('admin.team.edit', $member) }}">{{ $member->name }} <span class="text-muted">{{ $member->role }}</span></a>
        @empty
            <p class="px-4 py-8 text-sm text-muted">No team members yet.</p>
        @endforelse
    </div>
@endsection
