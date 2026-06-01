<?php
namespace App\Http\Controllers;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller {
    public function index() {
        $data = Galeri::latest()->paginate(10);
        return view('admin.galeri.index', compact('data'));
    }
    public function create() {
        return view('admin.galeri.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'judul_foto' => 'required|string|max:255',
            'tanggal_upload' => 'required|date',
            'gambar' => 'required|image|max:2048',
        ]);
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('galeri_fotos', 'public');
        }
        Galeri::create($validated);
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri ditambahkan.');
    }
    public function edit(Galeri $galeri) {
        return view('admin.galeri.edit', compact('galeri'));
    }
    public function update(Request $request, Galeri $galeri) {
        $validated = $request->validate([
            'judul_foto' => 'required|string|max:255',
            'tanggal_upload' => 'required|date',
            'gambar' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('gambar')) {
            if ($galeri->gambar) Storage::disk('public')->delete($galeri->gambar);
            $validated['gambar'] = $request->file('gambar')->store('galeri_fotos', 'public');
        }
        $galeri->update($validated);
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri diperbarui.');
    }
    public function destroy(Galeri $galeri) {
        if ($galeri->gambar) Storage::disk('public')->delete($galeri->gambar);
        $galeri->delete();
        return redirect()->route('admin.galeri.index')->with('success', 'Galeri dihapus.');
    }
}
