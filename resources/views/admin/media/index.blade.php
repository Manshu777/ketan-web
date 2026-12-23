@extends('layouts.admin')
@section('title', 'Photographs')
@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <form class="flex flex-wrap gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" placeholder="Search" class="admin-input w-48">
            <select name="category" class="admin-select w-48">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="featured" value="1" @checked(request()->boolean('featured'))> Featured</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="sample" value="1" @checked(request()->boolean('sample'))> Sample</label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="trashed" value="1" @checked(request()->boolean('trashed'))> Archive</label>
            <button class="btn btn-line-dark" type="submit">Filter</button>
        </form>
        <a href="{{ route('admin.media.create') }}" class="btn btn-gold">Upload</a>
    </div>
    <div x-data="{
        count: 0,
        refresh() {
            const boxes = document.querySelectorAll('[data-media-select]');
            this.count = document.querySelectorAll('[data-media-select]:checked').length;
            this.$refs.all.checked = boxes.length > 0 && this.count === boxes.length;
            this.$refs.all.indeterminate = this.count > 0 && this.count < boxes.length;
        },
        toggleAll(checked) {
            document.querySelectorAll('[data-media-select]').forEach((box) => { box.checked = checked; });
            this.refresh();
        },
        destroySelected() {
            if (this.count === 0) {
                return;
            }
            const label = this.count === 1 ? 'this photograph' : this.count + ' photographs';
            if (!confirm('Move ' + label + ' to the archive?')) {
                return;
            }
            this.$refs.action.value = 'delete';
            this.$refs.form.requestSubmit();
        }
    }" @change="refresh()">
        <form id="media-bulk" x-ref="form" method="POST" action="{{ route('admin.media.bulk') }}">
            @csrf
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <label class="flex items-center gap-2 text-sm">
                    <input x-ref="all" type="checkbox" @change="toggleAll($event.target.checked)">
                    Select all
                </label>
                <span class="text-sm text-muted" x-text="count + ' selected'"></span>
                <select x-ref="action" name="action" class="admin-select w-48">
                    <option value="feature">Feature + set homepage hero</option>
                    <option value="unfeature">Unfeature</option>
                    <option value="activate">Publish</option>
                    <option value="deactivate">Hide</option>
                    <option value="assign">Add categories</option>
                    <option value="move">Move to categories</option>
                    <option value="delete">Archive</option>
                </select>
                <select name="category_ids[]" class="admin-select w-56">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-line-dark" type="submit">Apply</button>
                <button class="btn btn-line-dark disabled:pointer-events-none disabled:opacity-40" type="button" :disabled="count === 0" @click="destroySelected()">Delete</button>
            </div>
        </form>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($photographs as $photo)
                <article class="border border-beige bg-white">
                    <img src="{{ $photo->url(400) }}" alt="" class="aspect-[4/5] w-full object-cover">
                    <div class="space-y-2 p-3 text-sm">
                        <label class="flex items-center gap-2"><input form="media-bulk" data-media-select type="checkbox" name="ids[]" value="{{ $photo->id }}"> {{ $photo->title }}</label>
                        @if ($photo->is_sample)<p class="text-[0.65rem] uppercase tracking-[0.14em] text-gold">Sample</p>@endif
                        <p class="text-muted">{{ $photo->categories->pluck('name')->join(', ') }}</p>
                        <div class="flex gap-3">
                            @if ($photo->trashed())
                                <form method="POST" action="{{ route('admin.media.restore', $photo->id) }}">@csrf<button type="submit">Restore</button></form>
                                <form method="POST" action="{{ route('admin.media.force', $photo->id) }}" onsubmit="return confirm('Permanently delete this photograph and its files?')">@csrf @method('DELETE')<button type="submit">Delete files</button></form>
                            @else
                                <a href="{{ route('admin.media.edit', $photo) }}">Edit</a>
                                <a href="{{ route('admin.media.original', $photo) }}">Original</a>
                                <form method="POST" action="{{ route('admin.media.destroy', $photo) }}" onsubmit="return confirm('Move this photograph to the archive?')">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
    <div class="mt-6">{{ $photographs->links() }}</div>
@endsection
