@extends('layouts.admin')
@section('title', $service->exists ? 'Edit service' : 'New service')
@section('content')
    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data" class="grid max-w-2xl gap-4">
        @csrf @if($service->exists) @method('PUT') @endif
        <label class="block"><span class="admin-label">Title</span><input name="title" value="{{ old('title', $service->title) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Description</span><textarea name="description" class="admin-textarea">{{ old('description', $service->description) }}</textarea></label>
        <label class="block"><span class="admin-label">Linked category</span>
            <select name="category_id" class="admin-select"><option value="">None</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $service->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>
        </label>
        <label class="block"><span class="admin-label">Button label</span><input name="cta_label" value="{{ old('cta_label', $service->cta_label) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Button URL</span><input name="cta_url" value="{{ old('cta_url', $service->cta_url) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Image</span><input type="file" name="image" class="admin-input"></label>
        <label class="block"><span class="admin-label">Order</span><input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="admin-input"></label>
        <label class="flex gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))> Visible</label>
        <button class="btn btn-gold w-fit" type="submit">Save</button>
    </form>
@endsection
