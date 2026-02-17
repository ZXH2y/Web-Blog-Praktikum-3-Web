<?php

namespace App\Http\Controllers;

use App\Models\Postingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard
     */
    public function tampilDashboard()
    {
        $user = Auth::user();
        $jumlahPostinganSaya = Postingan::where('user_id', $user->id)->count();
        $jumlahSemuaPostingan = Postingan::count();

        return view('dashboard.index', compact('user', 'jumlahPostinganSaya', 'jumlahSemuaPostingan'));
    }
}
