<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-ink leading-tight tracking-tight uppercase">
            {{ __('Edit Jadwal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-canvas border border-fog shadow-soft-lift rounded-xl overflow-hidden">
                <div class="p-8">
                    <h3 class="text-display-xs text-ink font-bold mb-6 border-b border-fog pb-4">Ubah Data Jadwal</h3>
                    
                    <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Mata Kuliah</label>
            <input type="text" name="mata_kuliah" value="{{ old('mata_kuliah', $jadwal->mata_kuliah) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('mata_kuliah') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Dosen</label>
            <input type="text" name="dosen" value="{{ old('dosen', $jadwal->dosen) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('dosen') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Hari</label>
            <input type="text" name="hari" value="{{ old('hari', $jadwal->hari) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('hari') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Jam Mulai</label>
            <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $jadwal->jam_mulai) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('jam_mulai') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Jam Selesai</label>
            <input type="time" name="jam_selesai" value="{{ old('jam_selesai', $jadwal->jam_selesai) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('jam_selesai') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Ruangan</label>
            <input type="text" name="ruangan" value="{{ old('ruangan', $jadwal->ruangan) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('ruangan') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

                        <div class="mt-8 pt-6 border-t border-fog flex items-center justify-end gap-6">
                            <a href="{{ route('admin.jadwal.index') }}" class="text-xs font-bold uppercase tracking-wider text-charcoal hover:text-ink transition">Batal</a>
                            <button type="submit" class="bg-primary text-on-ink text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-md hover:bg-primary-deep transition shadow-soft-lift cursor-pointer">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
