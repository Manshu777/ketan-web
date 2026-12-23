@extends('layouts.admin')
@section('title', 'Homepage')
@section('content')
    <form method="POST" action="{{ route('admin.homepage.update') }}" class="space-y-6">
        @csrf @method('PUT')
        @foreach ($sections as $section)
            <fieldset class="border border-beige bg-white p-5">
                <legend class="px-2 font-serif text-2xl">{{ str_replace('-', ' ', $section->key) }}</legend>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <label class="block"><span class="admin-label">Eyebrow</span><input name="sections[{{ $section->key }}][eyebrow]" value="{{ old('sections.'.$section->key.'.eyebrow', $section->eyebrow) }}" class="admin-input"></label>
                    <label class="block"><span class="admin-label">Heading</span><input name="sections[{{ $section->key }}][heading]" value="{{ old('sections.'.$section->key.'.heading', $section->heading) }}" class="admin-input"></label>
                    <label class="block"><span class="admin-label">Order</span><input type="number" name="sections[{{ $section->key }}][sort_order]" value="{{ old('sections.'.$section->key.'.sort_order', $section->sort_order) }}" class="admin-input"></label>
                    <label class="mt-6 flex items-center gap-2 text-sm"><input type="checkbox" name="sections[{{ $section->key }}][is_enabled]" value="1" @checked(old('sections.'.$section->key.'.is_enabled', $section->is_enabled))> Visible</label>
                </div>
                @foreach (($section->content ?? []) as $field => $value)
                    <label class="mt-4 block"><span class="admin-label">{{ str_replace('_', ' ', $field) }}</span>
                        @if (strlen((string) $value) > 120)
                            <textarea name="sections[{{ $section->key }}][content][{{ $field }}]" class="admin-textarea">{{ old('sections.'.$section->key.'.content.'.$field, $value) }}</textarea>
                        @else
                            <input name="sections[{{ $section->key }}][content][{{ $field }}]" value="{{ old('sections.'.$section->key.'.content.'.$field, $value) }}" class="admin-input">
                        @endif
                    </label>
                @endforeach
            </fieldset>
        @endforeach
        <button class="btn btn-gold" type="submit">Save homepage</button>
    </form>
@endsection
