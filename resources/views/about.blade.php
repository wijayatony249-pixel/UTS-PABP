<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About | Kafe App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#0f172a; --muted:#475569; --stroke:rgba(15,23,42,.12); --card:rgba(255,255,255,.72); }
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;font-family:"Manrope",sans-serif;color:var(--ink);background:linear-gradient(140deg,#f3fbff,#eef4ff);padding:1rem;display:grid;place-items:center}
        .card{width:min(1000px,100%);border:1px solid var(--stroke);border-radius:22px;background:var(--card);backdrop-filter:blur(10px);box-shadow:0 24px 60px rgba(15,23,42,.12);padding:1.2rem}
        .nav{display:flex;gap:.55rem;flex-wrap:wrap;margin-bottom:.9rem}
        .nav a{text-decoration:none;color:var(--ink);font-size:.82rem;font-weight:700;padding:.43rem .76rem;border-radius:999px;border:1px solid var(--stroke);background:rgba(255,255,255,.84)}
        h1{margin:.4rem 0 .5rem;font-family:"Outfit",sans-serif;font-size:clamp(1.8rem,4vw,2.8rem)}
        p{margin:0;color:var(--muted);line-height:1.75}
        .grid{margin-top:1rem;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.8rem}
        .item{border:1px solid var(--stroke);border-radius:16px;background:rgba(255,255,255,.84);padding:.9rem}
        .item b{display:block;font-size:1.15rem}
        .item span{font-size:.82rem;color:var(--muted)}
        @media (max-width:900px){.grid{grid-template-columns:1fr}}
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

    <h1>About Kafe App</h1>
    <p>Halaman ini menjelaskan implementasi Laravel MVC yang tersambung ke database <b>kafe_db</b>, sekaligus menampilkan ringkasan data operasional kafe secara real-time.</p>

    <div class="grid">
        <article class="item"><b>{{ $stats['total_menu'] }}</b><span>Total Data Menu</span></article>
        <article class="item"><b>{{ $stats['total_kategori'] }}</b><span>Total Kategori</span></article>
        <article class="item"><b>{{ $stats['total_meja'] }}</b><span>Total Meja</span></article>
    </div>
</section>
</body>
</html>
