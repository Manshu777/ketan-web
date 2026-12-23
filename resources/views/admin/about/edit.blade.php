@extends('layouts.admin')
@section('title', 'About page')
@section('content')
    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="grid max-w-3xl gap-5">
        @csrf @method('PUT')
        <label class="block"><span class="admin-label">Page title</span><input name="title" value="{{ old('title', $page->title) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Owner name</span><input name="owner_name" value="{{ old('owner_name', $site->get('owner_name')) }}" class="admin-input"></label>
        @foreach (['banner_title' => 'Banner title', 'biography' => 'Biography', 'studio_story' => 'Our story', 'philosophy' => 'Philosophy', 'mission' => 'Mission', 'vision' => 'Vision', 'journey' => 'Journey', 'approach' => 'Creative approach', 'equipment' => 'Equipment'] as $field => $label)
            <label class="block"><span class="admin-label">{{ $label }}</span><textarea name="content[{{ $field }}]" class="admin-textarea">{{ old('content.'.$field, $page->content($field)) }}</textarea></label>
        @endforeach
        <label class="block"><span class="admin-label">Portrait</span><input type="file" name="portrait" accept="image/*" class="admin-input"></label>
        <label class="block"><span class="admin-label">Banner</span><input type="file" name="banner" accept="image/*" class="admin-input"></label>
        <label class="block"><span class="admin-label">Meta title</span><input name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Meta description</span><textarea name="meta_description" class="admin-textarea">{{ old('meta_description', $page->meta_description) }}</textarea></label>
        <p class="text-sm text-muted">Statistics, team members and behind-the-scenes photographs are managed separately. Statistics stay hidden until both a label and a value are saved in settings.</p>
        <button class="btn btn-gold w-fit" type="submit">Save about page</button>
    </form>
@endsection
