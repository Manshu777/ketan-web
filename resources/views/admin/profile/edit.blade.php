@extends('layouts.admin')
@section('title', 'Profile')
@section('content')
    <form method="POST" action="{{ route('admin.profile.update') }}" class="grid max-w-xl gap-4">
        @csrf @method('PUT')
        <label class="block"><span class="admin-label">Name</span><input name="name" value="{{ old('name', $account->name) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Email</span><input type="email" name="email" value="{{ old('email', $account->email) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Phone</span><input name="phone" value="{{ old('phone', $account->phone) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Current password</span><input type="password" name="current_password" class="admin-input"></label>
        <label class="block"><span class="admin-label">New password</span><input type="password" name="password" class="admin-input"></label>
        <label class="block"><span class="admin-label">Confirm new password</span><input type="password" name="password_confirmation" class="admin-input"></label>
        <button class="btn btn-gold w-fit" type="submit">Update profile</button>
    </form>
@endsection
