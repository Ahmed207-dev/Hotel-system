@extends('layouts.app')
@section('title', 'Home')

@section('content')
@php
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');

    // Same role checks as the sidebar: [route, title, description, icon]
    $role = auth()->user()->role;
    $links = [];

    // admin
    if ($role === 'admin') {
        $links[] = ['admin.managers.index',  'Managers',  'Add and manage hotel managers', 'person-badge'];
        $links[] = ['admin.reception.index', 'Reception', 'Manage the reception team',     'headset'];
        $links[] = ['admin.clients.index',   'Clients',   'View and manage all clients',   'people'];
    }

    // manager
    if (in_array($role, ['admin', 'manager'])) {
        $links[] = ['manager.clients.index',       'Manage Clients',       'Create and edit client accounts',   'person-lines-fill'];
        $links[] = ['manager.receptionists.index', 'Manage Receptionists', 'Manage receptionists and bans',     'headset'];
        $links[] = ['manager.floors.index',        'Manage Floors',        'Organize the hotel floors',         'layers'];
        $links[] = ['manager.rooms.index',         'Manage Rooms',         'Prices, capacity and room numbers', 'door-closed'];
    }

    // user
    if (in_array($role, ['admin', 'user'])) {
        $links[] = ['client.index',           'Make Reservations', 'Browse rooms and book your stay', 'calendar-plus'];
        $links[] = ['client.my-reservations', 'My Reservations',   'See all your bookings',           'journal-check'];
    }

    // receptionist
    if (in_array($role, ['admin', 'reception'])) {
        $links[] = ['reception.pending.index',      'Manage Clients',          'Review and approve new clients',   'hourglass-split'];
        $links[] = ['reception.Approved.index',     'My Approved Clients',     'Clients you have approved',        'patch-check'];
        $links[] = ['reception.reservations.index', 'My Clients Reservations', 'Reservations made by your clients', 'calendar-check'];
    }
@endphp

<style>
    .hero {
        position: relative; overflow: hidden;
        border-radius: 22px; padding: 2.25rem;
        color: #fff;
        background: linear-gradient(120deg, #4a4ad8 0%, #6a5cf5 55%, #8b7bff 100%);
    }
    .hero::after {
        content: ""; position: absolute; right: -60px; top: -60px;
        width: 260px; height: 260px; border-radius: 50%;
        background: rgba(255, 255, 255, .12);
    }
    .hero::before {
        content: ""; position: absolute; right: 120px; bottom: -90px;
        width: 200px; height: 200px; border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }
    .hero > * { position: relative; z-index: 1; }
    .hero .date-chip {
        display: inline-flex; align-items: center; gap: .4rem;
        background: rgba(255, 255, 255, .16); border-radius: 999px;
        padding: .3rem .8rem; font-size: .8rem; margin-bottom: .9rem;
    }
    .quick-card {
        display: flex; flex-direction: column; gap: .9rem; height: 100%;
        padding: 1.35rem; text-decoration: none; color: inherit;
        transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease;
    }
    .quick-card:hover {
        transform: translateY(-3px); border-color: var(--primary);
        box-shadow: 0 12px 24px -14px var(--primary); color: inherit;
    }
    .quick-card .icon-box {
        display: grid; place-items: center; width: 46px; height: 46px;
        border-radius: 14px; background: var(--primary-soft); color: var(--primary);
        font-size: 1.3rem;
    }
    .quick-card .go { color: var(--primary); font-size: .85rem; font-weight: 600; margin-top: auto; }
    .stat-value { font-size: 1.75rem; font-weight: 700; letter-spacing: -.02em; line-height: 1.1; }
    @media (prefers-reduced-motion: reduce) { .quick-card { transition: none; } }
</style>

{{-- Hero --}}
<div class="hero mb-4">
    <span class="date-chip"><i class="bi bi-calendar3"></i> {{ now()->format('l, d F Y') }}</span>
    <h1 class="fw-bold mb-2" style="font-size: clamp(1.6rem, 3vw, 2.2rem); letter-spacing: -.02em;">
        {{ $greeting }}, {{ Auth::user()->name ?? 'there' }} 
    </h1>
    <p class="mb-0" style="max-width: 520px; opacity: .9;">
        Welcome to the Hotel control panel. Pick a section below to manage your hotel.
    </p>
</div>

{{-- Optional stats: pass $stats from the controller (see instructions) --}}
@isset($stats)
<div class="row g-3 mb-4">
    @foreach ($stats as $stat)
    <div class="col-6 col-lg-3">
        <div class="panel panel-body d-flex align-items-center gap-3 h-100">
            <span class="avatar"><i class="bi bi-{{ $stat['icon'] ?? 'bar-chart' }} fs-5"></i></span>
            <div>
                <div class="stat-value">{{ $stat['value'] }}</div>
                <div class="small text-muted">{{ $stat['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endisset

{{-- Quick actions --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="h5 fw-bold m-0">Quick access</h2>
</div>

<div class="row g-3">
    @foreach ($links as [$routeName, $title, $text, $icon])
        @if (Route::has($routeName))
        <div class="col-12 col-sm-6 col-xl-4">
            <a href="{{ route($routeName) }}" class="panel quick-card">
                <span class="icon-box"><i class="bi bi-{{ $icon }}"></i></span>
                <div>
                    <div class="fw-bold fs-6">{{ $title }}</div>
                    <div class="small text-muted">{{ $text }}</div>
                </div>
                <span class="go">Open <i class="bi bi-arrow-right ms-1"></i></span>
            </a>
        </div>
        @endif
    @endforeach
</div>
@endsection