<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Nilai;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPelatih = User::where('role', 'pelatih')->count();
        $jumlahKelas = Kelas::count();
        $jumlahSiswa = Siswa::count();
        $jumlahJadwal = Jadwal::count();
        $jumlahNilai = Nilai::count();

        return view('admin.dashboard', compact(
            'jumlahPelatih',
            'jumlahKelas',
            'jumlahSiswa',
            'jumlahJadwal',
            'jumlahNilai'
        ));
    }
}