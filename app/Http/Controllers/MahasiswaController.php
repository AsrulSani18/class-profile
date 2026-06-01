<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller {
    public function index() {
        $data = Mahasiswa::latest()->paginate(10);
        return view('admin.mahasiswa.index', compact('data'));
    }
    public function create() {
        return view('admin.mahasiswa.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|unique:mahasiswas,nim|max:20',
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa_fotos', 'public');
        }
        Mahasiswa::create($validated);
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data ditambahkan.');
    }
    public function edit(Mahasiswa $mahasiswa) {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }
    public function update(Request $request, Mahasiswa $mahasiswa) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:20|unique:mahasiswas,nim,'.$mahasiswa->id,
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
            $validated['foto'] = $request->file('foto')->store('mahasiswa_fotos', 'public');
        }
        $mahasiswa->update($validated);
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data diperbarui.');
    }
    public function destroy(Mahasiswa $mahasiswa) {
        if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
        $mahasiswa->delete();
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data dihapus.');
    }
}
