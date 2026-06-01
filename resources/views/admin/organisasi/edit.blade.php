<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-ink leading-tight tracking-tight uppercase">
            {{ __('Edit Organisasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-canvas border border-fog shadow-soft-lift rounded-xl overflow-hidden">
                <div class="p-8">
                    <h3 class="text-display-xs text-ink font-bold mb-6 border-b border-fog pb-4">Ubah Data Organisasi</h3>
                    
                    <form action="{{ route('admin.organisasi.update', $organisasi->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $organisasi->nama) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('nama') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Jabatan</label>
            <input type="text" name="jabatan" value="{{ old('jabatan', $organisasi->jabatan) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('jabatan') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Deskripsi</label>
            <textarea name="deskripsi" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200" rows="4">{{ old('deskripsi', $organisasi->deskripsi) }}</textarea>
            @error('deskripsi') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Foto</label>

            @if($organisasi->foto)
                <div class="mb-3"><img src="{{ asset('storage/' . $organisasi->foto) }}" class="h-20 w-auto rounded-lg shadow-soft-lift border border-fog"></div>
            @endif
            <input type="file" name="foto" class="block w-full bg-canvas text-ink rounded-md py-2 px-3 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            <p class="text-xs text-graphite mt-1.5">Maksimal 2MB dengan format JPG, JPEG, atau PNG</p>
            @error('foto') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

                        <div class="mt-8 pt-6 border-t border-fog flex items-center justify-end gap-6">
                            <a href="{{ route('admin.organisasi.index') }}" class="text-xs font-bold uppercase tracking-wider text-charcoal hover:text-ink transition">Batal</a>
                            <button type="submit" class="bg-primary text-on-ink text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-md hover:bg-primary-deep transition shadow-soft-lift cursor-pointer">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
