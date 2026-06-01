<?php
namespace App\Http\Controllers;
use App\Models\Organisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrganisasiController extends Controller {
    public function index() {
        $data = Organisasi::latest()->paginate(10);
        return view('admin.organisasi.index', compact('data'));
    }
    public function create() {
        return view('admin.organisasi.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('organisasi_fotos', 'public');
        }
        Organisasi::create($validated);
        return redirect()->route('admin.organisasi.index')->with('success', 'Data ditambahkan.');
    }
    public function edit(Organisasi $organisasi) {
        return view('admin.organisasi.edit', compact('organisasi'));
    }
    public function update(Request $request, Organisasi $organisasi) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('foto')) {
            if ($organisasi->foto) Storage::disk('public')->delete($organisasi->foto);
            $validated['foto'] = $request->file('foto')->store('organisasi_fotos', 'public');
        }
        $organisasi->update($validated);
        return redirect()->route('admin.organisasi.index')->with('success', 'Data diperbarui.');
    }
    public function destroy(Organisasi $organisasi) {
        if ($organisasi->foto) Storage::disk('public')->delete($organisasi->foto);
        $organisasi->delete();
        return redirect()->route('admin.organisasi.index')->with('success', 'Data dihapus.');
    }
}
