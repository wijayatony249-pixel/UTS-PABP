<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Meja;
use Illuminate\Support\Facades\DB;

class CafeController extends Controller
{
    public function index()
    {
        $menus = Menu::with('kategori')
            ->where('aktif', 1)
            ->orderBy('nama')
            ->get();

        $mejas = Meja::orderBy('kode')->get();

        $summary = [
            'menu_aktif' => (int) $menus->count(),
            'kategori' => (int) $menus->pluck('kategori_id')->unique()->count(),
            'meja_kosong' => (int) $mejas->where('status', 'kosong')->count(),
        ];

        return view('welcome', compact('menus', 'mejas', 'summary'));
    }

    public function about()
    {
        $stats = [
            'total_menu' => (int) Menu::count(),
            'total_kategori' => (int) DB::table('kategori_menu')->count(),
            'total_meja' => (int) Meja::count(),
        ];

        return view('about', compact('stats'));
    }

    public function contact()
    {
        return view('contact');
    }
}
