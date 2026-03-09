<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Kopi Kita | Form Menu</title>
    <link rel="stylesheet" href="/uts/app.css">
</head>
<body>
<main class="shell">
    <section class="panel">
        <header class="topbar">
            <div class="brand">UTS Kopi Kita</div>
            <nav class="nav">
                <a href="{{ route('uts.menu.index') }}">Daftar Menu</a>
                <a href="{{ route('uts.about') }}">About</a>
                <a href="{{ route('uts.contact') }}">Contact</a>
            </nav>
        </header>
        <div class="content" style="max-width:680px;margin:0 auto;">
            <h2 id="title" style="margin:0 0 8px;">Tambah Menu</h2>
            <p style="margin:0;color:var(--muted)">Isi data dengan valid agar langsung tersimpan di resource API.</p>
            <div id="msg" class="msg"></div>
            <form id="menuForm" class="card reveal delay-1">
                <label>Nama Menu</label>
                <input name="nama" required>
                <div class="grid">
                    <div>
                        <label>Harga</label>
                        <input name="harga" type="number" min="0" step="0.01" required>
                    </div>
                    <div>
                        <label>Stok</label>
                        <input name="stok" type="number" min="0" required>
                    </div>
                </div>
                <div class="grid">
                    <div>
                        <label>Kategori</label>
                        <select name="kategori_id" id="kategoriSelect" required></select>
                    </div>
                    <div>
                        <label>Status</label>
                        <select name="aktif" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex;gap:8px;margin-top:12px;">
                    <button class="primary" type="submit" id="btnSave">Simpan</button>
                    <a class="btn-light" href="{{ route('uts.menu.index') }}">Kembali</a>
                </div>
            </form>
        </div>
    </section>
</main>
<script>
const tokenKey = 'jwt_token';
const msg = document.getElementById('msg');
const form = document.getElementById('menuForm');
const title = document.getElementById('title');
const btnSave = document.getElementById('btnSave');
const kategoriSelect = document.getElementById('kategoriSelect');
const pathParts = window.location.pathname.split('/');
const isEdit = pathParts[pathParts.length - 1] === 'edit';
const menuId = isEdit ? pathParts[pathParts.length - 2] : null;

function show(text, type) {
    msg.className = `msg ${type}`;
    msg.textContent = text;
    msg.style.display = 'block';
}

function getToken() {
    return localStorage.getItem(tokenKey);
}

function authHeaders() {
    return {'Content-Type':'application/json', 'Accept':'application/json', 'Authorization':`Bearer ${getToken()}`};
}

function ensureToken() {
    if (!getToken()) {
        window.location.href = '{{ route('uts.login') }}';
        return false;
    }
    return true;
}

async function loadKategori() {
    const res = await fetch('/api/kategori-menu', {headers: authHeaders()});
    const json = await res.json();
    if (!res.ok) throw new Error(json.message || 'Gagal memuat kategori');
    kategoriSelect.innerHTML = '<option value="">Pilih kategori</option>' + json.map((k) =>
        `<option value="${k.id}">${k.nama}</option>`
    ).join('');
}

async function loadDetailIfEdit() {
    if (!isEdit || !menuId) return;
    title.textContent = 'Edit Menu';
    btnSave.textContent = 'Update';
    const res = await fetch(`/api/menu/${menuId}`, {headers: authHeaders()});
    const json = await res.json();
    if (!res.ok) throw new Error(json.message || 'Gagal memuat detail');
    const data = json.data;
    form.nama.value = data.nama;
    form.harga.value = data.harga;
    form.stok.value = data.stok;
    form.kategori_id.value = data.kategori_id;
    form.aktif.value = String(data.aktif);
}

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    msg.style.display = 'none';
    const payload = {
        nama: form.nama.value,
        harga: form.harga.value,
        stok: form.stok.value,
        kategori_id: form.kategori_id.value,
        aktif: form.aktif.value
    };
    const url = isEdit ? `/api/menu/${menuId}` : '/api/menu';
    const method = isEdit ? 'PUT' : 'POST';
    const res = await fetch(url, {method, headers: authHeaders(), body: JSON.stringify(payload)});
    const json = await res.json();
    if (!res.ok) return show(json.message || 'Simpan gagal', 'err');
    show(json.message || 'Berhasil disimpan', 'ok');
    setTimeout(() => { window.location.href = '{{ route('uts.menu.index') }}'; }, 700);
});

(async function init() {
    if (!ensureToken()) return;
    try {
        await loadKategori();
        await loadDetailIfEdit();
    } catch (err) {
        show(err.message || 'Terjadi kesalahan', 'err');
    }
})();
</script>
</body>
</html>
