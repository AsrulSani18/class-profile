<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Pengumuman;
use App\Models\Tugas;
use App\Models\Jadwal;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahPengumuman = Pengumuman::count();
        $jumlahTugasAktif = Tugas::where('deadline', '>=', now())->count();
        $jumlahMataKuliah = Jadwal::select('mata_kuliah')->distinct()->count();

        return view('admin.dashboard', compact(
            'jumlahMahasiswa',
            'jumlahPengumuman',
            'jumlahTugasAktif',
            'jumlahMataKuliah'
        ));
    }
}
