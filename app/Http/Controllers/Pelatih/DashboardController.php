<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\Kelas;

class DashboardController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with([
            'jadwal',
            'siswa.nilai'
        ])
        ->where('user_id', auth()->id())
        ->first();
        return view('pelatih.dashboard', compact('kelas'));
    }
}