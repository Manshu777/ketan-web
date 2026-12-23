@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-muted">Drag a row to change the order of that group. Categories with photographs cannot be deleted.</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-gold">New category</a>
    </div>
    <div class="border border-beige bg-white" data-sortable="{{ route('admin.categories.reorder') }}">
        @foreach ($categories as $category)
            <div class="flex items-center justify-between gap-4 border-b border-beige px-4 py-3" draggable="true" data-id="{{ $category->id }}">
                <div class="flex items-center gap-3">
                    <x-icon name="grip-vertical" class="h-4 w-4 text-muted" />
                    <div>
                        <p class="{{ $category->parent_id ? 'pl-6' : 'font-medium' }}">{{ $category->name }}</p>
                        <p class="pl-6 text-xs text-muted">/photos/{{ $category->slug }} · {{ $category->type }} · {{ $category->is_active ? 'Visible' : 'Hidden' }}</p>
                    </div>
                </div>
                <div class="flex gap-4 text-sm">
                    @if ($category->show_on_homepage)<span class="text-gold">Home</span>@endif
                    <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                        @csrf @method('DELETE')
                        <button class="text-muted" type="submit">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
