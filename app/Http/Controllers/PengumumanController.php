<?php
namespace App\Http\Controllers;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller {
    public function index() {
        $data = Pengumuman::latest()->paginate(10);
        return view('admin.pengumuman.index', compact('data'));
    }
    public function create() {
        return view('admin.pengumuman.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi_pengumuman' => 'required|string',
            'tanggal' => 'required|date',
        ]);
        Pengumuman::create($validated);
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman ditambahkan.');
    }
    public function edit(Pengumuman $pengumuman) {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }
    public function update(Request $request, Pengumuman $pengumuman) {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'isi_pengumuman' => 'required|string',
            'tanggal' => 'required|date',
        ]);
        $pengumuman->update($validated);
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman diperbarui.');
    }
    public function destroy(Pengumuman $pengumuman) {
        $pengumuman->delete();
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman dihapus.');
    }
}
