@extends('layouts.app')
@section('title','Login - BakeSphere ERP')
@section('content')
<body class="auth-body">
    <div class="auth-card">
        <section class="auth-hero">
            <div class="logo-mark">🥐</div>
            <h1>World class Bakery ERP prototype.</h1>
            <p>Professional Laravel + PHP + MySQL ERP for bakery orders, billing, inventory, staff scheduling, financial reports and thermal receipt printing.</p>
            <div class="pill-row"><span class="pill">POS Billing</span><span class="pill">Inventory Auto Update</span><span class="pill">Gantt Chart</span><span class="pill">Dark / Light Mode</span></div>
        </section>
        <form class="login-form" method="post" action="{{ route('login.store') }}">
            @csrf
            <h2>Sign in</h2><p class="mini">Demo: admin@bakesphere.test / password</p>
            <div class="field"><label>Email</label><input class="input" name="email" type="email" value="{{ old('email','admin@bakesphere.test') }}" required></div><br>
            <div class="field"><label>Password</label><input class="input" name="password" type="password" value="password" required></div><br>
            <label class="mini"><input type="checkbox" name="remember"> Remember me</label><br><br>
            <button class="btn btn-primary" style="width:100%;justify-content:center">Login to ERP</button>
        </form>
    </div>
</body>
@endsection
