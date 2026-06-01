<x-public-layout title="Galeri">
    <div class="max-w-7xl mx-auto py-20 px-6">
        <div class="mb-12">
            <span class="text-xs font-semibold uppercase tracking-widest text-primary">Dokumentasi Momen</span>
            <h1 class="text-display-lg text-ink mt-2 font-bold tracking-tight">Galeri Kegiatan Kelas</h1>
            <p class="text-body-md text-charcoal mt-2 max-w-xl">Momen kebersamaan, dokumentasi perkuliahan, kelompok belajar, dan acara keakraban kelas G2025.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($galeris as $g)
                <!-- card-article-tile with hover zoom -->
                <div class="group relative bg-canvas rounded-xl shadow-soft-lift overflow-hidden border border-fog flex flex-col h-72">
                    <div class="w-full h-full overflow-hidden relative">
                        <img src="{{ asset('storage/' . $g->gambar) }}" alt="{{ $g->judul_foto }}" class="w-full h-full object-cover transition duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-ink-deep/80 via-ink-deep/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex flex-col justify-end p-6">
                            <span class="text-[10px] font-bold text-primary-bright uppercase tracking-widest mb-1.5">
                                <i class="ph ph-calendar"></i> {{ \Carbon\Carbon::parse($g->tanggal_upload)->translatedFormat('d M Y') }}
                            </span>
                            <h3 class="text-body-emphasis text-white font-bold tracking-tight">{{ $g->judul_foto }}</h3>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-cloud rounded-xl border border-fog">
                    <i class="ph ph-image-broken text-5xl text-steel mb-3 inline-block"></i>
                    <p class="text-body-emphasis text-ink">Dokumentasi galeri foto masih kosong.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            {{ $galeris->links() }}
        </div>
    </div>
</x-public-layout>