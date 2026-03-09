<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Kopi Kita | About</title>
    <link rel="stylesheet" href="/uts/app.css">
</head>
<body>
<main class="shell">
    <section class="panel">
        <header class="topbar">
            <div class="brand">UTS Kopi Kita</div>
            <nav class="nav">
                <a href="{{ route('uts.login') }}">Login</a>
                <a href="{{ route('uts.register') }}">Register</a>
                <a href="{{ route('uts.contact') }}">Contact</a>
            </nav>
        </header>
        <div class="content">
            <h2 style="margin:0 0 8px;">About Kopi Kita</h2>
            <div class="card">
                <p style="margin:0;color:var(--muted);line-height:1.6;">
                    Kopi Kita adalah project UTS full-stack berbasis Laravel dengan JWT authentication.
                    Aplikasi ini menyediakan autentikasi API (register, login, refresh, logout) dan
                    pengelolaan data menu secara CRUD melalui frontend multi-halaman.
                </p>
                <div class="chips">
                    <span class="chip">REST API</span>
                    <span class="chip">JWT Auth</span>
                    <span class="chip">CRUD Menu</span>
                </div>
            </div>
        </div>
    </section>
</main>
</body>
</html>
