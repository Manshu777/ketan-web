<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-ink px-5 text-ivory">
    <form method="POST" action="{{ route('admin.password.email') }}" class="w-full max-w-md">
        @csrf
        <h1 class="font-serif text-4xl">Reset password</h1>
        @if (session('status'))<p class="mt-4 text-sm text-gold">{{ session('status') }}</p>@endif
        <label class="mt-8 block text-sm">Email
            <input name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full border border-ivory/20 bg-transparent px-3 py-3">
        </label>
        @error('email')<p class="mt-2 text-sm text-gold">{{ $message }}</p>@enderror
        <button class="btn btn-gold mt-8" type="submit">Send reset link</button>
        <a href="{{ route('admin.login') }}" class="mt-4 block text-sm text-ivory/60">Back to sign in</a>
    </form>
</body>
</html>
