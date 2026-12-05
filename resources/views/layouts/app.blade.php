<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('apex.company.short') }}</title>
    @include('partials.theme-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
@php($me = auth()->user())
<div class="app">
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">A</span>
            <span class="brand-name">Apex<small>Furniture &amp; Interiors</small></span>
        </a>
        @foreach ($nav as $group => $links)
            <div class="nav-group">
                <span class="eyebrow">{{ $group }}</span>
                @foreach ($links as $l)
                    <a class="side-link {{ $l['active'] ? 'active' : '' }}" href="{{ $l['url'] }}" @if($l['active']) aria-current="page" @endif>
                        <i class="{{ $l['icon'] }}"></i>{{ $l['label'] }}
                        @if ($l['count']) <span class="count">{{ $l['count'] }}</span> @endif
                    </a>
                @endforeach
            </div>
        @endforeach
        <div class="side-foot">
            <div class="dropup">
                <a class="side-link" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar sm">{{ $me->initials() }}</span>
                    <span class="lh-sm text-truncate"><span class="d-block text-truncate">{{ $me->name }}</span><span class="small-2 text-muted">{{ $me->role()?->label() }}{{ $me->team ? ' · '.$me->team : '' }}</span></span>
                    <i class="fa-solid fa-ellipsis ms-auto"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fa-regular fa-user me-2"></i>Profile &amp; password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="logoutForm">@csrf
                            <button class="dropdown-item"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Sign out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
            <nav class="crumbs" aria-label="Breadcrumb">
                @foreach ($crumbs as $i => $c)
                    @php([$label, $url] = is_array($c) ? $c : [$c, null])
                    @if ($loop->last)
                        <span class="here">{{ $label }}</span>
                    @else
                        @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span>{{ $label }}</span>@endif<span class="sep">/</span>
                    @endif
                @endforeach
            </nav>
            <div class="search-cmd" data-search-url="{{ route('ajax.search') }}">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input id="globalSearch" class="form-control" placeholder="Search clients, orders, invoices" autocomplete="off" aria-label="Search">
                <button type="button" class="kbd-btn" data-palette-open aria-label="Open command palette (Ctrl or Cmd + K)"><kbd class="mod-key">⌘K</kbd></button>
                <div class="suggest" id="globalSuggest" role="listbox"></div>
            </div>
            @include('partials.accent-picker')
            <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Switch theme"><i class="fa-solid fa-sun"></i><i class="fa-solid fa-moon"></i></button>
        </header>

        <main class="page">
            @if (session('status'))
                <div class="callout ok mb-4 d-flex align-items-center" role="status"><i class="fa-solid fa-check me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close ms-auto small" onclick="this.parentElement.remove()" aria-label="Dismiss"></button></div>
            @endif
            @if ($errors->any() && ! ($hideErrorSummary ?? false))
                <div class="callout danger mb-4" role="alert">
                    <strong>Please check the form.</strong>
                    <ul class="mb-0 mt-1 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
<div class="palette" id="palette" role="dialog" aria-modal="true" aria-label="Command palette" hidden>
    <div class="palette-scrim" data-palette-close></div>
    <div class="palette-box">
        <div class="palette-input"><i class="fa-solid fa-magnifying-glass"></i>
            <input id="paletteInput" placeholder="Type a command, or search clients, orders, invoices…" autocomplete="off" spellcheck="false" role="combobox" aria-expanded="true" aria-controls="paletteList">
            <kbd>esc</kbd></div>
        <div class="palette-list" id="paletteList" role="listbox" data-search-url="{{ route('ajax.search') }}"></div>
        <div class="palette-foot"><span><kbd>↑</kbd><kbd>↓</kbd> move</span><span><kbd>↵</kbd> open</span><span class="ms-auto"><kbd class="mod-key">⌘K</kbd> toggle</span></div>
    </div>
</div>
<script type="application/json" id="paletteCommands">@json($commands)</script>
@stack('modals')
@stack('scripts')
</body>
</html>
