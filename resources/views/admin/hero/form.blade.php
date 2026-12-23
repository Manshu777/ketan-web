@extends('layouts.admin')
@section('title', $slide->exists ? 'Edit slide' : 'New slide')
@section('content')
    <form method="POST" action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="grid max-w-3xl gap-5">
        @csrf
        @if ($slide->exists) @method('PUT') @endif
        <label class="block"><span class="admin-label">Eyebrow</span><input name="eyebrow" value="{{ old('eyebrow', $slide->eyebrow) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Heading</span><input name="heading" value="{{ old('heading', $slide->heading) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Description</span><textarea name="description" class="admin-textarea">{{ old('description', $slide->description) }}</textarea></label>
        <label class="block"><span class="admin-label">Alt text</span><input name="alt_text" value="{{ old('alt_text', $slide->alt_text) }}" class="admin-input"></label>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block"><span class="admin-label">Primary label</span><input name="primary_label" value="{{ old('primary_label', $slide->primary_label) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Primary URL</span><input name="primary_url" value="{{ old('primary_url', $slide->primary_url) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Secondary label</span><input name="secondary_label" value="{{ old('secondary_label', $slide->secondary_label) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Secondary URL</span><input name="secondary_url" value="{{ old('secondary_url', $slide->secondary_url) }}" class="admin-input"></label>
        </div>
        <label class="block">
            <span class="admin-label">Choose from Photographs</span>
            <select name="media_image_id" class="admin-input">
                <option value="">Keep current image</option>
                @foreach ($photographs as $photograph)
                    <option value="{{ $photograph->id }}" @selected((int) old('media_image_id', $selectedMediaImageId) === $photograph->id)>{{ $photograph->title }}</option>
                @endforeach
            </select>
            <span class="mt-1 block text-xs text-muted">Select an existing published photograph, or upload a separate hero image below.</span>
        </label>
        <label class="block"><span class="admin-label">Upload desktop image</span><input type="file" name="image" accept="image/*" class="admin-input"></label>
        <label class="block"><span class="admin-label">Mobile image</span><input type="file" name="mobile_image" accept="image/*" class="admin-input"></label>
        <label class="block"><span class="admin-label">Order</span><input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order ?? 0) }}" class="admin-input"></label>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active ?? true))> Active</label>
        @if ($slide->image_path)<img src="{{ $slide->imageUrl() }}" alt="" class="h-56 object-cover">@endif
        <button class="btn btn-gold w-fit" type="submit">Save slide</button>
    </form>
    @if ($slide->exists)
        <form class="mt-4" method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}">@csrf @method('DELETE')<button class="text-sm text-muted" type="submit">Delete slide</button></form>
    @endif
@endsection
