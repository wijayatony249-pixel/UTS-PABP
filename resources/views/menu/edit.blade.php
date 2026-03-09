<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Menu | Kafe App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --ink:#0f172a; --muted:#475569; --stroke:rgba(15,23,42,.14); --card:rgba(255,255,255,.78); }
        *{box-sizing:border-box}
        body{margin:0;font-family:"Manrope",sans-serif;color:var(--ink);background:linear-gradient(140deg,#f3fbff,#eef4ff);padding:1rem}
        .shell{max-width:760px;margin:0 auto}
        .card{border:1px solid var(--stroke);border-radius:20px;background:var(--card);box-shadow:0 24px 60px rgba(15,23,42,.12);padding:1rem}
        .nav{display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:.7rem}
        .nav a{text-decoration:none;color:var(--ink);font-size:.82rem;font-weight:700;padding:.42rem .74rem;border-radius:999px;border:1px solid var(--stroke);background:#fff}
        label{display:block;font-size:.8rem;font-weight:700;margin-bottom:.3rem;color:var(--muted)}
        input,select{width:100%;padding:.56rem .64rem;border:1px solid var(--stroke);border-radius:10px;background:#fff;font:inherit}
        .row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.6rem}
        .btn{display:inline-block;margin-top:.7rem;padding:.56rem .9rem;border-radius:10px;border:none;background:linear-gradient(120deg,#0ea5a3,#2563eb);color:#fff;font-weight:700;cursor:pointer}
        .errors{padding:.55rem .7rem;border-radius:10px;background:rgba(220,38,38,.12);color:#991b1b;font-size:.84rem;margin-bottom:.7rem}
        @media (max-width:720px){.row{grid-template-columns:1fr}}
    </style>
</head>
<body>
<main class="shell">
    <section class="card">
        <nav class="nav" aria-label="Main navigation">
            <a href="/">Home</a>
            <a href="{{ route('menu.index') }}">Manage Menu</a>
        </nav>

        <h1 style="font-size:1.4rem;margin:.2rem 0 .7rem;">Edit Menu</h1>

        @if($errors->any())
            <div class="errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('menu.update', $menu) }}">
            @csrf
            @method('PUT')

            <label>Nama Menu</label>
            <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" required>

            <div class="row" style="margin-top:.55rem;">
                <div>
                    <label>Kategori</label>
                    <select name="kategori_id" required>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(old('kategori_id', $menu->kategori_id) == $kategori->id)>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Aktif</label>
                    <select name="aktif" required>
                        <option value="1" @selected(old('aktif', (string) $menu->aktif) == '1')>Ya</option>
                        <option value="0" @selected(old('aktif', (string) $menu->aktif) == '0')>Tidak</option>
                    </select>
                </div>
            </div>

            <div class="row" style="margin-top:.55rem;">
                <div>
                    <label>Harga</label>
                    <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga', $menu->harga) }}" required>
                </div>
                <div>
                    <label>Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok', $menu->stok) }}" required>
                </div>
            </div>

            <button class="btn" type="submit">Update</button>
        </form>
    </section>
</main>
</body>
</html>
