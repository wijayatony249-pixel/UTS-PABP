<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kafe App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Outfit:wght@500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-a: #f3fbff;
            --bg-b: #eef4ff;
            --ink: #0f172a;
            --muted: #475569;
            --card: rgba(255, 255, 255, 0.68);
            --stroke: rgba(15, 23, 42, 0.12);
            --accent: #0ea5a3;
            --accent-2: #2563eb;
            --ok: #15803d;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--ink);
            font-family: "Manrope", sans-serif;
            background:
                radial-gradient(circle at 10% 10%, rgba(14, 165, 163, 0.18), transparent 35%),
                radial-gradient(circle at 95% 85%, rgba(37, 99, 235, 0.16), transparent 35%),
                linear-gradient(140deg, var(--bg-a), var(--bg-b));
            padding: 1rem;
        }

        .shell {
            max-width: 1150px;
            margin: 0 auto;
        }

        .glass {
            border: 1px solid var(--stroke);
            background: var(--card);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            animation: fadeUp 700ms ease both;
        }

        .hero {
            padding: 1.4rem 1.4rem 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        .nav {
            display: flex;
            gap: 0.55rem;
            flex-wrap: wrap;
            margin-bottom: 0.9rem;
        }

        .nav a {
            text-decoration: none;
            color: var(--ink);
            font-size: 0.82rem;
            font-weight: 700;
            padding: 0.43rem 0.76rem;
            border-radius: 999px;
            border: 1px solid var(--stroke);
            background: rgba(255, 255, 255, 0.84);
            transition: transform 180ms ease, background 180ms ease;
        }

        .nav a:hover { transform: translateY(-2px); background: #fff; }

        .tag {
            display: inline-flex;
            padding: 0.32rem 0.7rem;
            border-radius: 999px;
            background: rgba(14, 165, 163, 0.14);
            color: #0f766e;
            font-size: 0.75rem;
            font-weight: 700;
        }

        h1 {
            margin: 0.75rem 0 0.45rem;
            font-family: "Outfit", sans-serif;
            font-size: clamp(1.8rem, 4.3vw, 3rem);
            line-height: 1.06;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            max-width: 70ch;
            line-height: 1.75;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .stat {
            border: 1px solid var(--stroke);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.8);
            padding: 0.85rem;
        }

        .stat b { display: block; font-size: 1.2rem; margin-bottom: 0.1rem; }
        .stat span { font-size: 0.8rem; color: var(--muted); }

        .content {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 0.95rem;
            padding: 1rem 1.4rem 1.3rem;
        }

        .panel {
            border: 1px solid var(--stroke);
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.82);
            overflow: hidden;
            animation: fadeUp 750ms ease both;
        }

        .panel h2 {
            margin: 0;
            font-size: 0.96rem;
            font-weight: 800;
            padding: 0.86rem 1rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.68rem 1rem; text-align: left; font-size: 0.88rem; }
        th { color: var(--muted); font-size: 0.79rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.02em; }
        tr + tr td { border-top: 1px solid rgba(15, 23, 42, 0.07); }

        .price { color: var(--accent-2); font-weight: 800; }

        .status {
            display: inline-block;
            border-radius: 999px;
            padding: 0.2rem 0.56rem;
            font-size: 0.76rem;
            border: 1px solid rgba(15, 23, 42, 0.15);
            background: #fff;
        }

        .status.kosong {
            border-color: rgba(21, 128, 61, 0.25);
            color: var(--ok);
            background: rgba(21, 128, 61, 0.1);
        }

        .empty { margin: 0; padding: 1rem; color: var(--muted); font-size: 0.88rem; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 960px) {
            .stats { grid-template-columns: 1fr; }
            .content { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="glass">
            <header class="hero">
                <nav class="nav" aria-label="Main navigation">
                    <a href="/">Home</a>
                    <a href="/about">About</a>
                    <a href="/contact">Contact</a>
                    <a href="/menu">Manage Menu</a>
                </nav>

                <span class="tag">Modern Cafe Dashboard</span>
                <h1>Live Data Menu dan Meja Kafe</h1>
                <p class="subtitle">
                    UI modern yang terhubung langsung ke <b>kafe_db</b>. Halaman ini menampilkan data real dari tabel
                    <b>menu</b>, <b>kategori_menu</b>, dan <b>meja</b> dengan animasi ringan.
                </p>

                <div class="stats">
                    <div class="stat"><b>{{ $summary['menu_aktif'] }}</b><span>Menu Aktif</span></div>
                    <div class="stat"><b>{{ $summary['kategori'] }}</b><span>Kategori Tersedia</span></div>
                    <div class="stat"><b>{{ $summary['meja_kosong'] }}</b><span>Meja Kosong</span></div>
                </div>
            </header>

            <div class="content">
                <section class="panel">
                    <h2>Daftar Menu</h2>
                    @if($menus->isEmpty())
                        <p class="empty">Belum ada data menu aktif.</p>
                    @else
                        <table>
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($menus as $menu)
                                    <tr>
                                        <td>{{ $menu->nama }}</td>
                                        <td>{{ $menu->kategori->nama ?? '-' }}</td>
                                        <td>{{ $menu->stok }}</td>
                                        <td class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </section>

                <section class="panel">
                    <h2>Status Meja</h2>
                    @if($mejas->isEmpty())
                        <p class="empty">Belum ada data meja.</p>
                    @else
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Kapasitas</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mejas as $meja)
                                    <tr>
                                        <td>{{ $meja->kode }}</td>
                                        <td>{{ $meja->kapasitas }} org</td>
                                        <td><span class="status {{ $meja->status }}">{{ ucfirst($meja->status) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </section>
            </div>
        </section>
    </main>
</body>
</html>
