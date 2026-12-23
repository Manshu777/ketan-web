@extends('layouts.admin')
@section('title', $member->exists ? 'Edit team member' : 'New team member')
@section('content')
    <form method="POST" action="{{ $member->exists ? route('admin.team.update', $member) : route('admin.team.store') }}" enctype="multipart/form-data" class="grid max-w-2xl gap-4">
        @csrf @if($member->exists) @method('PUT') @endif
        <label class="block"><span class="admin-label">Name</span><input name="name" value="{{ old('name', $member->name) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Role</span><input name="role" value="{{ old('role', $member->role) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Bio</span><textarea name="bio" class="admin-textarea">{{ old('bio', $member->bio) }}</textarea></label>
        <label class="block"><span class="admin-label">Photograph</span><input type="file" name="photo" class="admin-input"></label>
        <label class="block"><span class="admin-label">Order</span><input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" class="admin-input"></label>
        <label class="flex gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->is_active ?? true))> Visible</label>
        <button class="btn btn-gold w-fit" type="submit">Save</button>
    </form>
@endsection
