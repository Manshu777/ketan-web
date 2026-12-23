<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Sign in — {{ $site->name() }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-ink px-5 text-ivory">
    <form method="POST" action="{{ route('admin.login.store') }}" class="w-full max-w-md">
        @csrf
        <img src="{{ $site->logo('light') }}" alt="{{ $site->name() }}" class="h-12 w-auto">
        <h1 class="mt-8 font-serif text-4xl">Admin sign in</h1>
        <p class="mt-3 text-sm text-ivory/60">For the photographer and editors. Public registration is closed.</p>
        @if (session('status'))<p class="mt-6 text-sm text-gold">{{ session('status') }}</p>@endif
        <label class="mt-8 block text-sm">Email
            <input name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full border border-ivory/20 bg-transparent px-3 py-3">
        </label>
        @error('email')<p class="mt-2 text-sm text-gold">{{ $message }}</p>@enderror
        <label class="mt-5 block text-sm">Password
            <input name="password" type="password" required class="mt-2 w-full border border-ivory/20 bg-transparent px-3 py-3">
        </label>
        <label class="mt-4 flex items-center gap-2 text-sm text-ivory/70"><input type="checkbox" name="remember" value="1"> Remember this browser</label>
        <button class="btn btn-gold mt-8 w-full" type="submit">Sign in</button>
        <a href="{{ route('admin.password.request') }}" class="mt-4 block text-sm text-ivory/60">Forgot password</a>
    </form>
</body>
</html>
