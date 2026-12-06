@php
    $theme = $erpSettings['theme'] ?? 'dark';
    $font = $erpSettings['text_style'] ?? 'Inter';
    $active = fn($name) => request()->routeIs($name.'*') ? 'active' : '';
@endphp
<!doctype html>
<html lang="en" data-theme="{{ $theme === 'auto' ? 'dark' : $theme }}" style="--brand: {{ $erpSettings['brand_color'] ?? '#e85d04' }}; --accent: {{ $erpSettings['accent_color'] ?? '#ffba08' }}; --font: {{ $font === 'System' ? 'system-ui' : ($font === 'Serif' ? 'Georgia' : $font) }}, system-ui; filter: brightness({{ $erpSettings['brightness'] ?? '100' }}%); --receipt-width: {{ $erpSettings['receipt_width'] ?? '80mm' }};">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BakeSphere ERP')</title>
    <link rel="stylesheet" href="{{ asset('css/erp.css') }}">
</head>
<body>
@if(auth()->check())
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge">🥐</div>
            <div><h2>BakeSphere ERP</h2><small>Pastry & Bakery Suite</small></div>
        </div>
        <nav class="nav">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">📊 Dashboard</a>
            @if(auth()->user()->isAdmin() || auth()->user()->isCashier())<a class="{{ request()->routeIs('orders.pos') ? 'active' : '' }}" href="{{ route('orders.pos') }}">🧾 POS Billing</a>@endif
            <a class="{{ request()->routeIs('orders.index') ? 'active' : '' }}" href="{{ route('orders.index') }}">📦 Orders</a>
            @if(auth()->user()->isAdmin())<a class="{{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">🍰 Products</a>@endif
            @if(auth()->user()->isAdmin() || auth()->user()->isStaff())<a class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}" href="{{ route('inventory.index') }}">🧂 Inventory</a>@endif
            @if(auth()->user()->isAdmin())
                <a class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">🚚 Suppliers</a>
                <a class="{{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}">👥 Staff & Gantt</a>
                <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">📈 Reports</a>
                <a class="{{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">⚙️ Settings</a>
            @endif
            <form method="post" action="{{ route('logout') }}">@csrf<button class="logout-btn">🚪 Logout</button></form>
        </nav>
        <div class="footer-note">BakeSphere ERP</div>
    </aside>
    <main class="main">
        <div class="topbar">
            <div><h1>@yield('page_title', 'Dashboard')</h1><div class="mini">{{ $erpSettings['shop_name'] ?? 'BakeSphere Pastry House' }}</div></div>
            <div class="user-chip"><div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div><div><b>{{ auth()->user()->name }}</b><div class="mini">{{ role_label(auth()->user()->role) }}</div></div></div>
        </div>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-error"><b>Please fix:</b><br>@foreach($errors->all() as $error) • {{ $error }}<br>@endforeach</div>@endif
        @yield('content')
    </main>
</div>
@else
    @yield('content')
@endif
<script src="{{ asset('js/erp-charts.js') }}"></script>
@stack('scripts')
</body>
</html>
