<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-ink leading-tight tracking-tight uppercase">
            {{ __('Edit Galeri') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-canvas border border-fog shadow-soft-lift rounded-xl overflow-hidden">
                <div class="p-8">
                    <h3 class="text-display-xs text-ink font-bold mb-6 border-b border-fog pb-4">Ubah Data Galeri</h3>
                    
                    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Judul Foto</label>
            <input type="text" name="judul_foto" value="{{ old('judul_foto', $galeri->judul_foto) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('judul_foto') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Gambar</label>

            @if($galeri->gambar)
                <div class="mb-3"><img src="{{ asset('storage/' . $galeri->gambar) }}" class="h-20 w-auto rounded-lg shadow-soft-lift border border-fog"></div>
            @endif
            <input type="file" name="gambar" class="block w-full bg-canvas text-ink rounded-md py-2 px-3 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            <p class="text-xs text-graphite mt-1.5">Maksimal 2MB dengan format JPG, JPEG, atau PNG</p>
            @error('gambar') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-ink text-sm font-semibold uppercase tracking-wider mb-2">Tanggal Upload</label>
            <input type="date" name="tanggal_upload" value="{{ old('tanggal_upload', $galeri->tanggal_upload->format('Y-m-d')) }}" class="block w-full bg-canvas text-ink rounded-md py-3 px-4 border border-steel focus:border-ink focus:ring-0 focus:outline-none text-sm transition duration-200">
            @error('tanggal_upload') <p class="text-bloom-deep text-xs italic mt-1.5 font-medium">{{ $message }}</p> @enderror
        </div>

                        <div class="mt-8 pt-6 border-t border-fog flex items-center justify-end gap-6">
                            <a href="{{ route('admin.galeri.index') }}" class="text-xs font-bold uppercase tracking-wider text-charcoal hover:text-ink transition">Batal</a>
                            <button type="submit" class="bg-primary text-on-ink text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-md hover:bg-primary-deep transition shadow-soft-lift cursor-pointer">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
