<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS Kopi Kita | Daftar Menu</title>
    <link rel="stylesheet" href="/uts/app.css">
</head>
<body>
<main class="shell">
    <section class="panel">
        <header class="topbar">
            <div class="brand">UTS Kopi Kita</div>
            <nav class="nav">
                <a href="{{ route('uts.menu.create') }}">Tambah Menu</a>
                <a href="{{ route('uts.about') }}">About</a>
                <a href="{{ route('uts.contact') }}">Contact</a>
                <button type="button" id="btnRefresh">Refresh Token</button>
                <button type="button" id="btnLogout">Logout</button>
            </nav>
        </header>
        <div class="content">
            <h2 style="margin:0 0 8px;">Daftar Menu</h2>
            <p style="margin:0;color:var(--muted)">Kelola data menu dari backend JWT API tanpa reload form server-side.</p>
            <div class="stats">
                <div class="stat"><small>Total Menu</small><strong id="statTotal">0</strong></div>
                <div class="stat"><small>Menu Aktif</small><strong id="statActive">0</strong></div>
                <div class="stat"><small>Kategori Dipakai</small><strong id="statKategori">0</strong></div>
            </div>
            <div id="msg" class="msg"></div>
            <div class="card reveal delay-1">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="menuBody"></tbody>
                </table>
            </div>
        </div>
    </section>
</main>
<script>
const tokenKey = 'jwt_token';
const msg = document.getElementById('msg');
const menuBody = document.getElementById('menuBody');
const statTotal = document.getElementById('statTotal');
const statActive = document.getElementById('statActive');
const statKategori = document.getElementById('statKategori');

function show(text, type) {
    msg.className = `msg ${type}`;
    msg.textContent = text;
    msg.style.display = 'block';
}

function getToken() {
    return localStorage.getItem(tokenKey);
}

function authHeaders() {
    return {'Accept':'application/json', 'Authorization':`Bearer ${getToken()}`};
}

function ensureToken() {
    if (!getToken()) {
        window.location.href = '{{ route('uts.login') }}';
        return false;
    }
    return true;
}

async function loadMenus() {
    const res = await fetch('/api/menu', {headers: authHeaders()});
    const json = await res.json();
    if (!res.ok) return show(json.message || 'Gagal memuat data', 'err');
    const rows = json.data.data || [];
    statTotal.textContent = String(rows.length);
    statActive.textContent = String(rows.filter((m) => String(m.aktif) === '1').length);
    statKategori.textContent = String(new Set(rows.map((m) => m.kategori_id)).size);
    if (!rows.length) {
        menuBody.innerHTML = '<tr><td colspan="6"><div class="empty">Belum ada data menu.</div></td></tr>';
        return;
    }
    menuBody.innerHTML = rows.map((m) => `
        <tr>
            <td>${m.nama}</td>
            <td>${m.kategori ? m.kategori.nama : '-'}</td>
            <td>Rp ${Number(m.harga).toLocaleString('id-ID')}</td>
            <td>${m.stok}</td>
            <td>${String(m.aktif) === '1' ? 'Aktif' : 'Nonaktif'}</td>
            <td class="actions">
                <a class="btn-light" href="/uts/menu/${m.id}/edit">Edit</a>
                <button class="btn-danger" onclick="deleteMenu(${m.id})">Hapus</button>
            </td>
        </tr>
    `).join('');
}

window.deleteMenu = async function(id) {
    if (!confirm('Hapus menu ini?')) return;
    const res = await fetch(`/api/menu/${id}`, {method:'DELETE', headers: authHeaders()});
    const json = await res.json();
    if (!res.ok) return show(json.message || 'Gagal menghapus', 'err');
    show(json.message || 'Berhasil dihapus', 'ok');
    await loadMenus();
};

document.getElementById('btnRefresh').addEventListener('click', async () => {
    const res = await fetch('/api/auth/refresh', {method:'POST', headers: authHeaders()});
    const json = await res.json();
    if (!res.ok) return show(json.message || 'Refresh gagal', 'err');
    localStorage.setItem(tokenKey, json.access_token);
    show('Token berhasil di-refresh', 'ok');
});

document.getElementById('btnLogout').addEventListener('click', async () => {
    await fetch('/api/auth/logout', {method:'POST', headers: authHeaders()});
    localStorage.removeItem(tokenKey);
    window.location.href = '{{ route('uts.login') }}';
});

(async function init() {
    if (!ensureToken()) return;
    await loadMenus();
})();
</script>
</body>
</html>
