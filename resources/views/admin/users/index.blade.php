@extends('layouts.admin')
@section('title', 'Accounts')
@section('content')
    <div class="mb-6 flex justify-end"><a class="btn btn-gold" href="{{ route('admin.users.create') }}">New account</a></div>
    <div class="divide-y divide-beige border border-beige bg-white">
        @foreach ($users as $account)
            <a class="flex justify-between px-4 py-3" href="{{ route('admin.users.edit', $account) }}"><span>{{ $account->name }}</span><span class="text-sm text-muted">{{ $account->role }} · {{ $account->email }}</span></a>
        @endforeach
    </div>
@endsection
