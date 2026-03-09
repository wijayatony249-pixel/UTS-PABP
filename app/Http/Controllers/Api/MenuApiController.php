<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuApiController extends Controller
{
    public function index()
    {
        $menus = Menu::with('kategori')->orderByDesc('id')->paginate(10);

        return response()->json([
            'message' => 'Daftar menu',
            'data' => $menus,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori_menu,id'],
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'aktif' => ['required', Rule::in([0, 1, '0', '1'])],
        ]);

        $menu = Menu::create($validated);

        return response()->json([
            'message' => 'Menu berhasil dibuat',
            'data' => $menu->load('kategori'),
        ], 201);
    }

    public function show(Menu $menu)
    {
        return response()->json([
            'message' => 'Detail menu',
            'data' => $menu->load('kategori'),
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori_menu,id'],
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'aktif' => ['required', Rule::in([0, 1, '0', '1'])],
        ]);

        $menu->update($validated);

        return response()->json([
            'message' => 'Menu berhasil diperbarui',
            'data' => $menu->load('kategori'),
        ]);
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus',
        ]);
    }
}
