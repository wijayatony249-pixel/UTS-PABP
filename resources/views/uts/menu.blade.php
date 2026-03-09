<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UTS | Menu Resource</title>
    <style>
        body{font-family:Segoe UI,Tahoma,sans-serif;max-width:980px;margin:24px auto;padding:0 12px}
        .top{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
        button,input,select{padding:8px}
        button{cursor:pointer}
        .grid{display:grid;grid-template-columns:1fr 1.2fr;gap:16px;margin-top:14px}
        table{width:100%;border-collapse:collapse}
        td,th{border:1px solid #ddd;padding:8px;font-size:14px}
        .msg{padding:10px;border-radius:8px;margin-top:10px;display:none}
        .ok{background:#e8f7ec;color:#146c2e}.err{background:#fdeaea;color:#8d1b1b}
        @media(max-width:900px){.grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<h1>Resource Menu (JWT Protected)</h1>
<div class="top">
    <a href="{{ route('uts.login') }}">Login</a>
    <a href="{{ route('uts.register') }}">Register</a>
    <button id="btnRefresh">Refresh Token</button>
    <button id="btnLogout">Logout</button>
</div>
<div id="msg" class="msg"></div>

<div class="grid">
    <section>
        <h3 id="formTitle">Tambah Menu</h3>
        <form id="menuForm">
            <input type="hidden" name="id">
            <div><input name="nama" placeholder="Nama menu" required></div>
            <div><input name="harga" type="number" min="0" step="0.01" placeholder="Harga" required></div>
            <div><input name="stok" type="number" min="0" placeholder="Stok" required></div>
            <div>
                <select name="kategori_id" id="kategoriSelect" required></select>
            </div>
            <div>
                <select name="aktif" required>
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <button type="submit" id="submitBtn">Simpan</button>
            <button type="button" id="cancelEdit" style="display:none">Batal Edit</button>
        </form>
    </section>

    <section>
        <h3>Daftar Menu</h3>
        <table>
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
            </thead>
            <tbody id="menuBody"></tbody>
        </table>
    </section>
</div>

<script>
const tokenKey = 'jwt_token';
const msg = document.getElementById('msg');
const form = document.getElementById('menuForm');
const menuBody = document.getElementById('menuBody');
const kategoriSelect = document.getElementById('kategoriSelect');
const submitBtn = document.getElementById('submitBtn');
const cancelEdit = document.getElementById('cancelEdit');
const formTitle = document.getElementById('formTitle');

function showMessage(text, type = 'ok') {
    msg.className = `msg ${type}`;
    msg.textContent = text;
    msg.style.display = 'block';
}

function getToken() {
    return localStorage.getItem(tokenKey);
}

function authHeaders() {
    return {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${getToken()}`
    };
}

function ensureToken() {
    if (!getToken()) {
        window.location.href = '{{ route('uts.login') }}';
        return false;
    }
    return true;
}

function resetForm() {
    form.reset();
    form.id.value = '';
    formTitle.textContent = 'Tambah Menu';
    submitBtn.textContent = 'Simpan';
    cancelEdit.style.display = 'none';
}

async function loadKategori() {
    const res = await fetch('/api/kategori-menu', {headers: authHeaders()});
    if (!res.ok) throw new Error('Gagal mengambil kategori');
    const data = await res.json();
    kategoriSelect.innerHTML = '<option value="">Pilih kategori</option>' +
        data.map(k => `<option value="${k.id}">${k.nama}</option>`).join('');
}

async function loadMenu() {
    const res = await fetch('/api/menu', {headers: authHeaders()});
    if (!res.ok) throw new Error('Gagal mengambil data menu');
    const json = await res.json();
    const menus = json.data.data || [];

    if (!menus.length) {
        menuBody.innerHTML = '<tr><td colspan="5">Belum ada data.</td></tr>';
        return;
    }

    menuBody.innerHTML = menus.map((m) => `
        <tr>
            <td>${m.nama}</td>
            <td>${m.kategori ? m.kategori.nama : '-'}</td>
            <td>${Number(m.harga).toLocaleString('id-ID')}</td>
            <td>${m.stok}</td>
            <td>
                <button onclick='editMenu(${JSON.stringify(m)})'>Edit</button>
                <button onclick='deleteMenu(${m.id})'>Hapus</button>
            </td>
        </tr>
    `).join('');
}

window.editMenu = function(menu) {
    form.id.value = menu.id;
    form.nama.value = menu.nama;
    form.harga.value = menu.harga;
    form.stok.value = menu.stok;
    form.kategori_id.value = menu.kategori_id;
    form.aktif.value = String(menu.aktif);
    formTitle.textContent = 'Edit Menu';
    submitBtn.textContent = 'Update';
    cancelEdit.style.display = 'inline-block';
};

window.deleteMenu = async function(id) {
    if (!confirm('Hapus data menu ini?')) return;
    const res = await fetch(`/api/menu/${id}`, {
        method: 'DELETE',
        headers: authHeaders()
    });
    const data = await res.json();
    if (!res.ok) return showMessage(data.message || 'Hapus gagal', 'err');
    showMessage(data.message || 'Menu dihapus');
    await loadMenu();
};

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = {
        nama: form.nama.value,
        harga: form.harga.value,
        stok: form.stok.value,
        kategori_id: form.kategori_id.value,
        aktif: form.aktif.value
    };

    const id = form.id.value;
    const url = id ? `/api/menu/${id}` : '/api/menu';
    const method = id ? 'PUT' : 'POST';

    const res = await fetch(url, {
        method,
        headers: authHeaders(),
        body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (!res.ok) return showMessage(data.message || 'Simpan gagal', 'err');

    showMessage(data.message || 'Berhasil');
    resetForm();
    await loadMenu();
});

cancelEdit.addEventListener('click', resetForm);

document.getElementById('btnRefresh').addEventListener('click', async () => {
    const res = await fetch('/api/auth/refresh', {method: 'POST', headers: authHeaders()});
    const data = await res.json();
    if (!res.ok) return showMessage(data.message || 'Refresh gagal', 'err');
    localStorage.setItem(tokenKey, data.access_token);
    showMessage('Token berhasil di-refresh');
});

document.getElementById('btnLogout').addEventListener('click', async () => {
    const res = await fetch('/api/auth/logout', {method: 'POST', headers: authHeaders()});
    localStorage.removeItem(tokenKey);
    if (!res.ok) return showMessage('Token lokal dihapus, logout server gagal', 'err');
    showMessage('Logout berhasil');
    window.location.href = '{{ route('uts.login') }}';
});

(async function init() {
    if (!ensureToken()) return;
    try {
        await loadKategori();
        await loadMenu();
    } catch (err) {
        showMessage(err.message || 'Terjadi kesalahan', 'err');
    }
})();
</script>
</body>
</html>
