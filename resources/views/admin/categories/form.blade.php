@extends('layouts.admin')
@section('title', $category->exists ? 'Edit category' : 'New category')
@section('content')
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="grid gap-8 lg:grid-cols-3">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div class="space-y-5 lg:col-span-2">
            <label class="block"><span class="admin-label">Name</span><input name="name" value="{{ old('name', $category->name) }}" class="admin-input" required></label>
            <label class="block"><span class="admin-label">Slug</span><input name="slug" value="{{ old('slug', $category->slug) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Parent</span>
                <select name="parent_id" class="admin-select">
                    <option value="">None</option>
                    @foreach ($parents as $parent)
                        <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block"><span class="admin-label">Short description</span><input name="excerpt" value="{{ old('excerpt', $category->excerpt) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Description</span><textarea name="description" class="admin-textarea min-h-32">{{ old('description', $category->description) }}</textarea></label>
            <label class="block"><span class="admin-label">Cover image</span><input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="admin-input"></label>
            @if ($category->cover_path)<img src="{{ $category->coverUrl() }}" alt="" class="h-40 w-32 object-cover">@endif
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block"><span class="admin-label">Meta title</span><input name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" class="admin-input"></label>
                <label class="block"><span class="admin-label">Meta description</span><textarea name="meta_description" class="admin-textarea">{{ old('meta_description', $category->meta_description) }}</textarea></label>
            </div>
        </div>
        <aside class="space-y-4 border border-beige bg-white p-5 h-fit">
            <label class="block"><span class="admin-label">Type</span>
                <select name="type" class="admin-select">
                    @foreach (['photos' => 'Photos', 'videos' => 'Videos', 'mixed' => 'Mixed'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $category->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block"><span class="admin-label">Menu order</span><input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Homepage order</span><input type="number" name="homepage_order" value="{{ old('homepage_order', $category->homepage_order) }}" class="admin-input"></label>
            @foreach (['is_active' => 'Published', 'show_in_nav' => 'Show in navigation', 'show_on_homepage' => 'Show on homepage', 'is_featured' => 'Featured'] as $field => $label)
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $category->{$field}))> {{ $label }}</label>
            @endforeach
            <button class="btn btn-gold w-full" type="submit">Save category</button>
        </aside>
    </form>
@endsection
