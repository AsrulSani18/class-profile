<?php
namespace App\Http\Controllers;
use App\Models\Tugas;
use Illuminate\Http\Request;

class TugasController extends Controller {
    public function index() {
        $data = Tugas::orderBy('deadline', 'asc')->paginate(10);
        return view('admin.tugas.index', compact('data'));
    }
    public function create() {
        return view('admin.tugas.create');
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'deadline' => 'required|date',
        ]);
        Tugas::create($validated);
        return redirect()->route('admin.tugas.index')->with('success', 'Tugas ditambahkan.');
    }
    public function edit(Tugas $tugas) {
        return view('admin.tugas.edit', compact('tugas'));
    }
    public function update(Request $request, Tugas $tugas) {
        $validated = $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'judul_tugas' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'deadline' => 'required|date',
        ]);
        $tugas->update($validated);
        return redirect()->route('admin.tugas.index')->with('success', 'Tugas diperbarui.');
    }
    public function destroy(Tugas $tugas) {
        $tugas->delete();
        return redirect()->route('admin.tugas.index')->with('success', 'Tugas dihapus.');
    }
}
