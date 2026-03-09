<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Kopi Kita | Register</title>
    <link rel="stylesheet" href="/uts/app.css">
</head>
<body>
<main class="shell">
    <section class="panel">
        <header class="topbar">
            <div class="brand">UTS Kopi Kita</div>
            <nav class="nav">
                <a href="{{ route('uts.login') }}">Login</a>
                <a href="{{ route('uts.about') }}">About</a>
                <a href="{{ route('uts.contact') }}">Contact</a>
            </nav>
        </header>
        <div class="content" style="max-width:540px;margin:0 auto;">
            <h2 style="margin:6px 0 4px;">Buat Akun</h2>
            <p style="margin:0;color:var(--muted)">Akun ini dipakai untuk akses endpoint JWT-protected.</p>
            <div id="msg" class="msg"></div>
            <form id="registerForm" style="margin-top:10px;" class="reveal delay-1">
                <label>Nama</label>
                <input name="name" placeholder="Nama lengkap" required>
                <label>Email</label>
                <input name="email" type="email" placeholder="email@contoh.com" required>
                <label>Password</label>
                <input name="password" type="password" placeholder="Minimal 8 karakter" required>
                <label>Konfirmasi Password</label>
                <input name="password_confirmation" type="password" placeholder="Ulangi password" required>
                <button class="primary" style="margin-top:10px;width:100%;" type="submit">Register</button>
            </form>
        </div>
    </section>
</main>
<script>
const form = document.getElementById('registerForm');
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
    const res = await fetch('/api/auth/register', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
        body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) return show(data.message || 'Register gagal', 'err');
    localStorage.setItem('jwt_token', data.access_token);
    show(data.message || 'Register berhasil', 'ok');
    window.location.href = '{{ route('uts.menu.index') }}';
});
</script>
</body>
</html>
