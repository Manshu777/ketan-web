@extends('layouts.admin')
@section('title', $photograph->exists ? 'Edit photograph' : 'Upload photographs')
@section('content')
    <form method="POST" action="{{ $photograph->exists ? route('admin.media.update', $photograph) : route('admin.media.store') }}" enctype="multipart/form-data" class="grid gap-8 lg:grid-cols-3" @unless($photograph->exists) data-redirect="{{ route('admin.media.index') }}" @endunless>
        @csrf
        @if ($photograph->exists) @method('PUT') @endif
        <div class="space-y-5 lg:col-span-2">
            @unless ($photograph->exists)
                <div data-dropzone class="border border-dashed border-beige bg-white p-10 text-center">
                    <p data-dropzone-label>Drop photographs here, or browse</p>
                    <input class="mt-4" type="file" name="files[]" accept="image/jpeg,image/png,image/webp" data-max-upload-bytes="{{ config('studio.max_upload_kb') * 1024 }}" multiple required>
                    <div data-image-editor class="mt-6 hidden text-left">
                        <div class="mb-3 flex items-center justify-between gap-4">
                            <p class="admin-label mb-0">Selected photographs</p>
                            <p data-editor-count class="text-xs text-muted"></p>
                        </div>
                        <div data-image-list class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3"></div>
                    </div>
                    <div data-upload-progress class="mt-4 hidden">
                        <div class="h-1 bg-beige"><div data-upload-bar class="h-1 bg-gold" style="width: 0"></div></div>
                        <p data-upload-label class="mt-2 text-sm text-muted">Waiting</p>
                    </div>
                </div>
            @else
                <div data-dropzone data-existing-source="{{ route('admin.media.original', $photograph) }}" data-existing-name="{{ $photograph->slug }}.{{ $photograph->extension ?: 'jpg' }}">
                    <img src="{{ $photograph->url(800) }}" alt="" class="max-h-[480px] w-full bg-beige object-contain">
                    <div class="mt-3 grid grid-cols-3 gap-2">
                        <button data-edit-current="crop" type="button" class="border border-beige bg-white px-3 py-2.5 text-xs font-semibold transition hover:border-gold hover:text-gold">Crop current</button>
                        <button data-edit-current="rotate-left" type="button" class="border border-beige bg-white px-3 py-2.5 text-xs font-semibold transition hover:border-gold hover:text-gold">↶ Rotate left</button>
                        <button data-edit-current="rotate-right" type="button" class="border border-beige bg-white px-3 py-2.5 text-xs font-semibold transition hover:border-gold hover:text-gold">↷ Rotate right</button>
                    </div>
                    <label class="mt-5 block"><span class="admin-label">Replace file</span><input type="file" name="replacement" accept="image/jpeg,image/png,image/webp" data-max-upload-bytes="{{ config('studio.max_upload_kb') * 1024 }}" class="admin-input"></label>
                    <div data-image-editor class="mt-5 hidden text-left">
                        <div class="mb-3 flex items-center justify-between gap-4">
                            <p class="admin-label mb-0">Replacement photograph</p>
                            <p data-editor-count class="text-xs text-muted"></p>
                        </div>
                        <div data-image-list class="grid max-w-sm gap-3"></div>
                    </div>
                </div>
                <label class="block"><span class="admin-label">Slug</span><input name="slug" value="{{ old('slug', $photograph->slug) }}" class="admin-input"></label>
            @endunless
            <label class="block"><span class="admin-label">Title</span><input name="title" value="{{ old('title', $photograph->title) }}" class="admin-input" required></label>
            <label class="block"><span class="admin-label">Alt text</span><input name="alt_text" value="{{ old('alt_text', $photograph->alt_text) }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Description</span><textarea name="description" class="admin-textarea min-h-28">{{ old('description', $photograph->description) }}</textarea></label>
        </div>
        <aside class="h-fit space-y-4 border border-beige bg-white p-5">
            <p class="admin-label">Categories</p>
            <div class="max-h-64 space-y-2 overflow-y-auto text-sm">
                @php($selected = old('category_ids', $photograph->exists ? $photograph->categories->pluck('id')->all() : []))
                @foreach ($categories as $category)
                    <label class="flex gap-2"><input type="checkbox" name="category_ids[]" value="{{ $category->id }}" @checked(in_array($category->id, $selected))> {{ $category->name }}</label>
                @endforeach
            </div>
            <label class="block"><span class="admin-label">Order</span><input type="number" name="sort_order" value="{{ old('sort_order', $photograph->sort_order ?? 0) }}" class="admin-input"></label>
            @foreach (['is_active' => 'Published', 'is_featured' => 'Featured', 'show_in_instagram' => 'Instagram grid', 'is_behind_the_scenes' => 'Behind the scenes'] as $field => $label)
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $photograph->{$field}))> {{ $label }}</label>
            @endforeach
            <button class="btn btn-gold w-full" type="submit">{{ $photograph->exists ? 'Save' : 'Upload' }}</button>
        </aside>
    </form>
    <div data-crop-modal class="fixed inset-0 z-[70] hidden items-center justify-center bg-ink/90 p-4" role="dialog" aria-modal="true" aria-labelledby="crop-title">
            <div class="w-full max-w-5xl bg-ivory shadow-2xl">
                <div class="flex items-center justify-between border-b border-beige px-5 py-4">
                    <div>
                        <p id="crop-title" class="font-serif text-2xl">Crop photograph</p>
                        <p class="mt-1 text-xs text-muted">Drag on the image to select the area you want to keep.</p>
                    </div>
                    <button data-crop-close type="button" class="inline-flex h-10 w-10 items-center justify-center border border-beige transition hover:border-gold" aria-label="Close crop editor">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>
                <div class="bg-ink p-4 sm:p-6">
                    <div data-crop-stage class="relative mx-auto w-fit max-w-full cursor-crosshair select-none overflow-hidden">
                        <img data-crop-image src="" alt="Photograph to crop" class="block max-h-[65vh] max-w-full object-contain" draggable="false">
                        <div data-crop-selection class="pointer-events-none absolute hidden border-2 border-gold bg-gold/10 shadow-[0_0_0_9999px_rgba(0,0,0,0.55)]"></div>
                    </div>
                </div>
                <div class="flex flex-col-reverse gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-muted">Tip: drag again to replace your selection.</p>
                    <div class="flex gap-2">
                        <button data-crop-reset type="button" class="btn btn-line-dark min-h-0 px-4 py-2">Reset</button>
                        <button data-crop-apply type="button" class="btn btn-gold min-h-0 px-4 py-2">Apply crop</button>
                    </div>
                </div>
            </div>
    </div>
@endsection
