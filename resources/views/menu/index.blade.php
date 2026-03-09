<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Menu | Kafe App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#0f172a; --muted:#475569; --stroke:rgba(15,23,42,.14); --card:rgba(255,255,255,.78); --accent:#2563eb; }
        *{box-sizing:border-box}
        body{margin:0;font-family:"Manrope",sans-serif;color:var(--ink);background:linear-gradient(140deg,#f3fbff,#eef4ff);padding:1rem}
        .shell{max-width:1100px;margin:0 auto}
        .card{border:1px solid var(--stroke);border-radius:20px;background:var(--card);box-shadow:0 24px 60px rgba(15,23,42,.12);padding:1rem;margin-bottom:1rem}
        .nav{display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.7rem}
        .nav a{text-decoration:none;color:var(--ink);font-size:.82rem;font-weight:700;padding:.42rem .74rem;border-radius:999px;border:1px solid var(--stroke);background:#fff}
        h1{margin:.2rem 0 .8rem;font-size:1.6rem}
        .grid{display:grid;grid-template-columns:1fr 1.5fr;gap:1rem}
        label{display:block;font-size:.8rem;font-weight:700;margin-bottom:.3rem;color:var(--muted)}
        input,select{width:100%;padding:.56rem .64rem;border:1px solid var(--stroke);border-radius:10px;background:#fff;font:inherit}
        .row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.6rem}
        .btn{display:inline-block;margin-top:.7rem;padding:.56rem .9rem;border-radius:10px;border:none;background:linear-gradient(120deg,#0ea5a3,var(--accent));color:#fff;font-weight:700;cursor:pointer;text-decoration:none}
        table{width:100%;border-collapse:collapse}
        th,td{text-align:left;padding:.58rem .62rem;font-size:.86rem}
        th{font-size:.78rem;text-transform:uppercase;letter-spacing:.02em;color:var(--muted)}
        tr+tr td{border-top:1px solid rgba(15,23,42,.08)}
        .actions{display:flex;gap:.4rem;align-items:center}
        .link{font-size:.8rem;text-decoration:none;color:#1d4ed8;font-weight:700}
        .danger{background:#ef4444;color:#fff;border:none;border-radius:8px;padding:.34rem .56rem;font-size:.75rem;cursor:pointer}
        .alert{padding:.55rem .7rem;border-radius:10px;background:rgba(21,128,61,.14);color:#166534;font-size:.85rem;margin-bottom:.7rem}
        .errors{padding:.55rem .7rem;border-radius:10px;background:rgba(220,38,38,.12);color:#991b1b;font-size:.84rem;margin-bottom:.7rem}
        @media (max-width:940px){.grid{grid-template-columns:1fr}.row{grid-template-columns:1fr}}
    </style>
</head>
<body>
<main class="shell">
    <section class="card">
        <nav class="nav" aria-label="Main navigation">
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/contact">Contact</a>
            <a href="/menu">Manage Menu</a>
        </nav>
        <h1>Kelola Data Menu</h1>

        @if(session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="grid">
            <section>
                <h2 style="font-size:1rem;margin:.1rem 0 .6rem;">Tambah Menu Baru</h2>
                <form method="POST" action="{{ route('menu.store') }}">
                    @csrf
                    <label>Nama Menu</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required>

                    <div class="row" style="margin-top:.55rem;">
                        <div>
                            <label>Kategori</label>
                            <select name="kategori_id" required>
                                <option value="">Pilih kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Aktif</label>
                            <select name="aktif" required>
                                <option value="1" @selected(old('aktif', '1') == '1')>Ya</option>
                                <option value="0" @selected(old('aktif') == '0')>Tidak</option>
                            </select>
                        </div>
                    </div>

                    <div class="row" style="margin-top:.55rem;">
                        <div>
                            <label>Harga</label>
                            <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga') }}" required>
                        </div>
                        <div>
                            <label>Stok</label>
                            <input type="number" name="stok" min="0" value="{{ old('stok', 0) }}" required>
                        </div>
                    </div>

                    <button class="btn" type="submit">Simpan</button>
                </form>
            </section>

            <section>
                <h2 style="font-size:1rem;margin:.1rem 0 .6rem;">Daftar Menu</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menus as $menu)
                            <tr>
                                <td>{{ $menu->nama }}</td>
                                <td>{{ $menu->kategori->nama ?? '-' }}</td>
                                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td>{{ $menu->stok }}</td>
                                <td class="actions">
                                    <a class="link" href="{{ route('menu.edit', $menu) }}">Edit</a>
                                    <form method="POST" action="{{ route('menu.destroy', $menu) }}" onsubmit="return confirm('Hapus menu ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Belum ada data menu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </div>
    </section>
</main>
</body>
</html>
