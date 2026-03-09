<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Kopi Kita | Login</title>
    <link rel="stylesheet" href="/uts/app.css">
</head>
<body>
<main class="shell">
    <section class="panel">
        <header class="topbar">
            <div class="brand">UTS Kopi Kita</div>
            <nav class="nav">
                <a href="{{ route('uts.register') }}">Register</a>
                <a href="{{ route('uts.about') }}">About</a>
                <a href="{{ route('uts.contact') }}">Contact</a>
            </nav>
        </header>
        <div class="content" style="max-width:540px;margin:0 auto;">
            <h2 style="margin:6px 0 4px;">Login</h2>
            <p style="margin:0;color:var(--muted)">Masuk untuk mengelola data menu lewat API.</p>
            <div id="msg" class="msg"></div>
            <form id="loginForm" style="margin-top:10px;" class="reveal delay-1">
                <label>Email</label>
                <input name="email" type="email" placeholder="email@contoh.com" required>
                <label>Password</label>
                <input name="password" type="password" placeholder="Password" required>
                <button class="primary" style="margin-top:10px;width:100%;" type="submit">Login</button>
            </form>
        </div>
    </section>
</main>
<script>
const form = document.getElementById('loginForm');
const msg = document.getElementById('msg');

function show(text, type) {
    msg.className = `msg ${type}`;
    msg.textContent = text;
    msg.style.display = 'block';
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    msg.style.display = 'none';
    const payload = Object.fromEntries(new FormData(form).entries());
    const res = await fetch('/api/auth/login', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
        body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) return show(data.message || 'Login gagal', 'err');
    localStorage.setItem('jwt_token', data.access_token);
    show(data.message || 'Login berhasil', 'ok');
    window.location.href = '{{ route('uts.menu.index') }}';
});
</script>
</body>
</html>
