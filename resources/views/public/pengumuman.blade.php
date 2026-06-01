<x-public-layout title="Pengumuman">
    <div class="max-w-7xl mx-auto py-20 px-6">
        <div class="mb-12">
            <span class="text-xs font-semibold uppercase tracking-widest text-primary">Informasi Resmi</span>
            <h1 class="text-display-lg text-ink mt-2 font-bold tracking-tight">Pengumuman Kelas</h1>
            <p class="text-body-md text-charcoal mt-2 max-w-xl">Pemberitahuan terkini, hasil rapat, informasi eksternal kampus, dan pesan penting pengurus kelas.</p>
        </div>
        
        <div class="space-y-6">
            @forelse($pengumumans as $p)
                <!-- HP Custom design announcement card -->
                <div class="bg-canvas border border-fog rounded-xl shadow-soft-lift overflow-hidden flex flex-col md:flex-row">
                    <div class="bg-ink text-on-ink p-8 flex flex-col justify-center items-center md:w-56 shrink-0 text-center border-b md:border-b-0 md:border-r border-ink-soft">
                        <i class="ph ph-megaphone text-3xl text-primary-bright mb-3"></i>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-steel mb-1">Tanggal Terbit</span>
                        <span class="text-body-emphasis font-bold text-white">{{ \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') }}</span>
                    </div>
                    
                    <div class="p-8 flex-1">
                        <h3 class="text-display-xs text-ink font-bold mb-4 leading-tight">{{ $p->judul }}</h3>
                        <div class="text-caption-md text-charcoal leading-relaxed whitespace-pre-line">
                            {!! nl2br(e($p->isi_pengumuman)) !!}
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-cloud rounded-xl border border-fog">
                    <i class="ph ph-bell-slash text-5xl text-steel mb-3 inline-block"></i>
                    <p class="text-body-emphasis text-ink">Belum ada pengumuman kelas terbaru.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            {{ $pengumumans->links() }}
        </div>
    </div>
</x-public-layout>