@props(['title' => 'Client portal'])
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · {{ config('apex.company.short') }}</title>
    @include('partials.theme-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php($me = auth()->user())
<nav class="pnav">
    <div class="inner">
        <a class="brand p-0" href="{{ route('portal.home') }}"><span class="brand-mark">A</span><span class="brand-name">Apex<small>Client portal</small></span></a>
        <a href="{{ route('portal.home') }}" class="l {{ request()->routeIs('portal.home') ? 'on' : '' }}">Overview</a>
        <a href="{{ route('portal.home') }}#orders" class="l">Orders</a>
        <a href="{{ route('portal.home') }}#billing" class="l d-none d-sm-inline">Invoices &amp; receipts</a>
        <a href="{{ route('portal.home') }}#docs" class="l d-none d-md-inline">Drawings</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            @include('partials.accent-picker')
            <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Switch theme"><i class="fa-solid fa-sun"></i><i class="fa-solid fa-moon"></i></button>
            <span class="text-muted small d-none d-md-inline">{{ $me->client?->name }}</span>
            <div class="dropdown"><button class="btn btn-ghost p-0" data-bs-toggle="dropdown" aria-label="Account"><span class="avatar">{{ $me->initials() }}</span></button>
                <ul class="dropdown-menu dropdown-menu-end"><li><span class="dropdown-item-text small text-muted">{{ $me->name }}</span></li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Account &amp; password</a></li>
                    <li><form method="post" action="{{ route('logout') }}">@csrf<button class="dropdown-item">Sign out</button></form></li></ul></div>
        </div>
    </div>
</nav>
<main class="wrap">
    @if (session('status'))<div class="callout ok mt-4" role="status">{{ session('status') }}</div>@endif
    @if ($errors->any())<div class="callout danger mt-4" role="alert">{{ $errors->first() }}</div>@endif
    {{ $slot }}
</main>
</body>
</html>
