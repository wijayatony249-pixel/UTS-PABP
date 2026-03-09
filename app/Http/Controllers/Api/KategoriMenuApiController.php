<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;

class KategoriMenuApiController extends Controller
{
    public function index()
    {
        return response()->json(
            KategoriMenu::orderBy('nama')->get()
        );
    }
}
