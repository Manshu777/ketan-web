@extends('layouts.admin')
@section('title', $video->exists ? 'Edit video' : 'New video')
@section('content')
    <form method="POST" action="{{ $video->exists ? route('admin.videos.update', $video) : route('admin.videos.store') }}" enctype="multipart/form-data" class="grid gap-8 lg:grid-cols-3">
        @csrf
        @if ($video->exists) @method('PUT') @endif
        <div class="space-y-5 lg:col-span-2">
            <label class="block"><span class="admin-label">Title</span><input name="title" value="{{ old('title', $video->title) }}" class="admin-input" required></label>
            @if ($video->exists)<label class="block"><span class="admin-label">Slug</span><input name="slug" value="{{ old('slug', $video->slug) }}" class="admin-input"></label>@endif
            <label class="block"><span class="admin-label">Provider</span>
                <select name="video_provider" class="admin-select">
                    @foreach (['upload' => 'MP4 upload', 'youtube' => 'YouTube', 'vimeo' => 'Vimeo'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('video_provider', $video->video_provider) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block"><span class="admin-label">YouTube or Vimeo URL</span><input name="video_url" value="{{ old('video_url', $video->video_provider === 'upload' ? '' : $video->video_url) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">MP4 file</span><input type="file" name="video" accept="video/mp4" class="admin-input"></label>
            <label class="block"><span class="admin-label">Thumbnail</span><input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="admin-input"></label>
            <label class="block"><span class="admin-label">Description</span><textarea name="description" class="admin-textarea">{{ old('description', $video->description) }}</textarea></label>
            <label class="block"><span class="admin-label">Alt text</span><input name="alt_text" value="{{ old('alt_text', $video->alt_text) }}" class="admin-input"></label>
        </div>
        <aside class="h-fit space-y-4 border border-beige bg-white p-5">
            <div class="max-h-56 space-y-2 overflow-y-auto text-sm">
                @php($selected = old('category_ids', $video->exists ? $video->categories->pluck('id')->all() : []))
                @foreach ($categories as $category)
                    <label class="flex gap-2"><input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked(in_array($category->id, $selected))> {{ $category->name }}</label>
                @endforeach
            </div>
            <label class="block"><span class="admin-label">Order</span><input type="number" name="sort_order" value="{{ old('sort_order', $video->sort_order ?? 0) }}" class="admin-input"></label>
            @foreach (['is_active' => 'Published', 'is_featured' => 'Featured on homepage', 'is_sample' => 'Mark as sample'] as $field => $label)
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $video->{$field}))> {{ $label }}</label>
            @endforeach
            <button class="btn btn-gold w-full" type="submit">Save video</button>
        </aside>
    </form>
    @if ($video->exists)
        <form class="mt-4" method="POST" action="{{ route('admin.videos.destroy', $video) }}" onsubmit="return confirm('Archive this video?')">@csrf @method('DELETE')<button class="text-sm text-muted" type="submit">Archive</button></form>
    @endif
@endsection
