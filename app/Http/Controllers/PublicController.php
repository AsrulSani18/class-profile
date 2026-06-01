<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Organisasi;
use App\Models\Jadwal;
use App\Models\Tugas;
use App\Models\Pengumuman;
use App\Models\Galeri;

class PublicController extends Controller
{
    public function beranda()
    {
        $stats = [
            'mahasiswa' => Mahasiswa::count(),
            'tugas_aktif' => Tugas::where('deadline', '>=', now())->count(),
            'pengumuman' => Pengumuman::count()
        ];
        return view('public.beranda', compact('stats'));
    }

    public function mahasiswa(Request $request)
    {
        $query = Mahasiswa::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
        }
        $mahasiswas = $query->paginate(12);
        return view('public.mahasiswa', compact('mahasiswas'));
    }

    public function organisasi()
    {
        $organisasi = Organisasi::all();
        return view('public.organisasi', compact('organisasi'));
    }

    public function jadwal()
    {
        $jadwals = Jadwal::orderBy('jam_mulai')->get()->groupBy('hari');
        return view('public.jadwal', compact('jadwals'));
    }

    public function tugas()
    {
        $tugas = Tugas::orderBy('deadline', 'asc')->paginate(10);
        return view('public.tugas', compact('tugas'));
    }

    public function pengumuman()
    {
        $pengumumans = Pengumuman::orderBy('tanggal', 'desc')->paginate(10);
        return view('public.pengumuman', compact('pengumumans'));
    }

    public function galeri()
    {
        $galeris = Galeri::orderBy('tanggal_upload', 'desc')->paginate(12);
        return view('public.galeri', compact('galeris'));
    }
}
