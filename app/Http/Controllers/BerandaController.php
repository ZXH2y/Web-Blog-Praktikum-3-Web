<?php

namespace App\Http\Controllers;

use App\Models\Postingan;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    /**
     * Tampilkan halaman beranda dengan semua postingan
     */
    public function tampilBeranda()
    {
        $postingan = Postingan::with('user')
            ->latest()
            ->paginate(9);

        return view('beranda.index', compact('postingan'));
    }
}
