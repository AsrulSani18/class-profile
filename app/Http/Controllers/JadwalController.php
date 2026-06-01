<?php
namespace App\Http\Controllers;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller {
    public function index() {
        $data = Jadwal::orderBy('hari')->orderBy('jam_mulai')->paginate(15);
        return view('admin.jadwal.index', compact('data'));
    }
    public function create() {
        return view('admin.jadwal.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'dosen' => 'required|string|max:255',
            'hari' => 'required|string|max:50',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'ruangan' => 'required|string|max:100',
        ]);
        Jadwal::create($validated);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal ditambahkan.');
    }
    public function edit(Jadwal $jadwal) {
        return view('admin.jadwal.edit', compact('jadwal'));
    }
    public function update(Request $request, Jadwal $jadwal) {
        $validated = $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'dosen' => 'required|string|max:255',
            'hari' => 'required|string|max:50',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'ruangan' => 'required|string|max:100',
        ]);
        $jadwal->update($validated);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal diperbarui.');
    }
    public function destroy(Jadwal $jadwal) {
        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal dihapus.');
    }
}
