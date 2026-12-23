<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Choose a password</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-ink px-5 text-ivory">
    <form method="POST" action="{{ route('admin.password.update') }}" class="w-full max-w-md">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <h1 class="font-serif text-4xl">Choose a new password</h1>
        <label class="mt-8 block text-sm">Email
            <input name="email" type="email" value="{{ old('email', $email) }}" required class="mt-2 w-full border border-ivory/20 bg-transparent px-3 py-3">
        </label>
        <label class="mt-5 block text-sm">Password
            <input name="password" type="password" required class="mt-2 w-full border border-ivory/20 bg-transparent px-3 py-3">
        </label>
        <label class="mt-5 block text-sm">Confirm password
            <input name="password_confirmation" type="password" required class="mt-2 w-full border border-ivory/20 bg-transparent px-3 py-3">
        </label>
        @error('email')<p class="mt-2 text-sm text-gold">{{ $message }}</p>@enderror
        @error('password')<p class="mt-2 text-sm text-gold">{{ $message }}</p>@enderror
        <button class="btn btn-gold mt-8" type="submit">Update password</button>
    </form>
</body>
</html>
