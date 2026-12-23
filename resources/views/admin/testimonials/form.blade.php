@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit testimonial' : 'New testimonial')
@section('content')
    <form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="grid max-w-2xl gap-4">
        @csrf @if($testimonial->exists) @method('PUT') @endif
        <label class="block"><span class="admin-label">Client name</span><input name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Event</span><input name="event_type" value="{{ old('event_type', $testimonial->event_type) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Review</span><textarea name="review" class="admin-textarea" required>{{ old('review', $testimonial->review) }}</textarea></label>
        <label class="block"><span class="admin-label">Rating</span><input type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Photograph</span><input type="file" name="photo" accept="image/*" class="admin-input"></label>
        <label class="block"><span class="admin-label">Order</span><input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" class="admin-input"></label>
        <label class="flex gap-2 text-sm"><input type="checkbox" name="is_approved" value="1" @checked(old('is_approved', $testimonial->is_approved))> Approved</label>
        <label class="flex gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $testimonial->is_featured))> Featured</label>
        <label class="flex gap-2 text-sm"><input type="checkbox" name="is_sample" value="1" @checked(old('is_sample', $testimonial->is_sample))> Sample content</label>
        <button class="btn btn-gold w-fit" type="submit">Save</button>
    </form>
    @if ($testimonial->exists)
        <form class="mt-4" method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}">@csrf @method('DELETE')<button class="text-sm text-muted" type="submit">Delete</button></form>
    @endif
@endsection
