@extends('layouts.admin')
@section('title', $account->exists ? 'Edit account' : 'New account')
@section('content')
    <form method="POST" action="{{ $account->exists ? route('admin.users.update', $account) : route('admin.users.store') }}" class="grid max-w-xl gap-4">
        @csrf @if($account->exists) @method('PUT') @endif
        <label class="block"><span class="admin-label">Name</span><input name="name" value="{{ old('name', $account->name) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Email</span><input type="email" name="email" value="{{ old('email', $account->email) }}" class="admin-input" required></label>
        <label class="block"><span class="admin-label">Phone</span><input name="phone" value="{{ old('phone', $account->phone) }}" class="admin-input"></label>
        <label class="block"><span class="admin-label">Role</span>
            <select name="role" class="admin-select">
                <option value="admin" @selected(old('role', $account->role) === 'admin')>Administrator</option>
                <option value="editor" @selected(old('role', $account->role) === 'editor')>Editor</option>
            </select>
        </label>
        <label class="block"><span class="admin-label">Password</span><input type="password" name="password" class="admin-input" {{ $account->exists ? '' : 'required' }}></label>
        <label class="block"><span class="admin-label">Confirm password</span><input type="password" name="password_confirmation" class="admin-input"></label>
        <button class="btn btn-gold w-fit" type="submit">Save account</button>
    </form>
    @if ($account->exists)
        <form class="mt-6" method="POST" action="{{ route('admin.users.destroy', $account) }}">@csrf @method('DELETE')<button class="text-sm text-muted" type="submit">Remove account</button></form>
    @endif
@endsection
