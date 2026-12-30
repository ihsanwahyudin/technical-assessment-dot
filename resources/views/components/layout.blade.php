@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
<a class="skip-link" href="#content">Skip to content</a>
@auth
    <div class="shell">
        <header class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
            <nav class="nav" aria-label="Main menu">
                <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                <a href="{{ route('products.index') }}" @if (request()->routeIs('products.*')) aria-current="page" @endif>Products</a>
                <a href="{{ route('categories.index') }}" @if (request()->routeIs('categories.*')) aria-current="page" @endif>Categories</a>
            </nav>
            <div class="account">
                <div class="account-name">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button-quiet" type="submit">Log out</button>
                </form>
            </div>
        </header>
        <main class="content" id="content">
            @if (session('success'))
                <p class="notice" role="status">{{ session('success') }}</p>
            @endif
            @if (session('error'))
                <p class="notice notice-error" role="alert">{{ session('error') }}</p>
            @endif
            {{ $slot }}
        </main>
    </div>
@else
    <main class="guest" id="content">{{ $slot }}</main>
@endauth
</body>
</html>
