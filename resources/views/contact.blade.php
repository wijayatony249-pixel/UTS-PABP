<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact | Kafe App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#0f172a; --muted:#475569; --stroke:rgba(15,23,42,.12); --card:rgba(255,255,255,.72); }
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;font-family:"Manrope",sans-serif;color:var(--ink);background:linear-gradient(140deg,#f3fbff,#eef4ff);padding:1rem;display:grid;place-items:center}
        .card{width:min(900px,100%);border:1px solid var(--stroke);border-radius:22px;background:var(--card);backdrop-filter:blur(10px);box-shadow:0 24px 60px rgba(15,23,42,.12);padding:1.2rem}
        .nav{display:flex;gap:.55rem;flex-wrap:wrap;margin-bottom:.9rem}
        .nav a{text-decoration:none;color:var(--ink);font-size:.82rem;font-weight:700;padding:.43rem .76rem;border-radius:999px;border:1px solid var(--stroke);background:rgba(255,255,255,.84)}
        h1{margin:.4rem 0 .5rem;font-family:"Outfit",sans-serif;font-size:clamp(1.8rem,4vw,2.8rem)}
        p{margin:0;color:var(--muted);line-height:1.75}
        .profile-card{margin-top:1rem;border:1px solid var(--stroke);border-radius:16px;background:rgba(255,255,255,.84);padding:.95rem}
        .profile-card h2{margin:0 0 .5rem;font-size:1rem}
        .profile-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.55rem}
        .profile-item{border:1px solid var(--stroke);border-radius:12px;background:#fff;padding:.7rem}
        .profile-item span{display:block;font-size:.76rem;color:var(--muted);margin-bottom:.2rem}
        .profile-item b{font-size:.92rem}
        .list{margin-top:1rem;display:grid;gap:.7rem}
        .item{border:1px solid var(--stroke);border-radius:16px;background:rgba(255,255,255,.84);padding:.9rem}
        .item b{display:block;margin-bottom:.2rem}
        @media (max-width:780px){.profile-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<section class="card">
    <nav class="nav" aria-label="Main navigation">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
        <a href="/menu">Manage Menu</a>
    </nav>

    <h1>Contact</h1>
    <p>Untuk reservasi meja, pemesanan event, atau kerja sama bisnis, gunakan kontak berikut.</p>

    <section class="profile-card" aria-label="Profil Mahasiswa">
        <h2>Profil Mahasiswa</h2>
        <div class="profile-grid">
            <div class="profile-item">
                <span>Nama</span>
                <b>Tony Wijaya</b>
            </div>
            <div class="profile-item">
                <span>NPM</span>
                <b>247006111104</b>
            </div>
            <div class="profile-item">
                <span>Kelas</span>
                <b>D</b>
            </div>
        </div>
    </section>

    <div class="list">
        <div class="item"><b>Email</b>hello@kafeapp.local</div>
        <div class="item"><b>Phone</b>+62 21 555 1234</div>
        <div class="item"><b>Address</b>Jl. Kopi Nusantara No. 12, Jakarta</div>
    </div>
</section>
</body>
</html>
