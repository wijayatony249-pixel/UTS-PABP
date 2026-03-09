<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Kopi Kita</title>
    <link rel="stylesheet" href="/uts/app.css">
</head>
<body>
<main class="shell">
    <section class="panel">
        <header class="topbar">
            <div class="brand">UTS Kopi Kita</div>
            <nav class="nav">
                <a href="{{ route('uts.register') }}">Register</a>
                <a href="{{ route('uts.login') }}">Login</a>
                <a href="{{ route('uts.menu.index') }}">Menu List</a>
                <a href="{{ route('uts.about') }}">About</a>
                <a href="{{ route('uts.contact') }}">Contact</a>
            </nav>
        </header>
        <div class="hero">
            <h1 class="reveal">Full-Stack UTS dengan JWT Auth</h1>
            <p>Aplikasi ini menyediakan endpoint auth (register, login, refresh, logout) dan CRUD menu yang dilindungi token JWT, plus frontend multi-halaman yang mengonsumsi API.</p>
            <div class="chips">
                <span class="chip">Laravel 9</span>
                <span class="chip">JWT Protected API</span>
                <span class="chip">Frontend Fetch API</span>
            </div>
            <div class="stats">
                <div class="stat reveal delay-1">
                    <small>Auth Endpoints</small>
                    <strong>4 + me</strong>
                </div>
                <div class="stat reveal delay-1">
                    <small>Resource</small>
                    <strong>Menu CRUD</strong>
                </div>
                <div class="stat reveal delay-2">
                    <small>Frontend Pages</small>
                    <strong>6 Halaman</strong>
                </div>
            </div>
        </div>
    </section>
</main>
</body>
</html>
