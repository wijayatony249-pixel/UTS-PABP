<?php

namespace App\Http\Controllers;

use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('kategori')->orderByDesc('id')->get();
        $kategoris = KategoriMenu::orderBy('nama')->get();

        return view('menu.index', compact('menus', 'kategoris'));
    }

    public function create()
    {
        return redirect()->route('menu.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori_menu,id'],
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'aktif' => ['required', Rule::in(['0', '1'])],
        ]);

        Menu::create($validated);

        return redirect()->route('menu.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function show(Menu $menu)
    {
        return redirect()->route('menu.edit', $menu);
    }

    public function edit(Menu $menu)
    {
        $kategoris = KategoriMenu::orderBy('nama')->get();

        return view('menu.edit', compact('menu', 'kategoris'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori_menu,id'],
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'aktif' => ['required', Rule::in(['0', '1'])],
        ]);

        $menu->update($validated);

        return redirect()->route('menu.index')->with('status', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menu.index')->with('status', 'Menu berhasil dihapus.');
    }
}
