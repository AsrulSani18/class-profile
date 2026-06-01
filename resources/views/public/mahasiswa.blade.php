<x-public-layout title="Mahasiswa">
    <div class="max-w-7xl mx-auto py-20 px-6">
        <div class="mb-12">
            <span class="text-xs font-semibold uppercase tracking-widest text-primary">Direktori Akademik</span>
            <h1 class="text-display-lg text-ink mt-2 font-bold tracking-tight">Daftar Mahasiswa Kelas</h1>
            <p class="text-body-md text-charcoal mt-2 max-w-2xl">Cari dan temukan kontak resmi serta informasi mahasiswa yang aktif di kelas G2025.</p>
        </div>
        
        <!-- Pill Search Bar with geometric design -->
        <form method="GET" action="{{ route('public.mahasiswa') }}" class="mb-12 max-w-md">
            <div class="flex shadow-soft-lift rounded-md border border-steel overflow-hidden bg-canvas">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan nama atau NIM..." class="flex-1 block w-full border-0 px-4 py-3 text-ink placeholder-graphite focus:ring-1 focus:ring-primary focus:outline-none text-sm">
                <button type="submit" class="inline-flex items-center px-6 py-3 text-xs font-bold uppercase tracking-wider text-on-ink bg-primary hover:bg-primary-deep transition">
                    <i class="ph ph-magnifying-glass mr-2 text-base"></i> Cari
                </button>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($mahasiswas as $m)
                <!-- card-product -->
                <div class="bg-canvas rounded-xl shadow-soft-lift border border-fog overflow-hidden hover:shadow-floating-modal transition duration-300 flex flex-col h-full">
                    <div class="relative bg-cloud aspect-square overflow-hidden flex items-center justify-center">
                        @if($m->foto)
                            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $m->foto) }}" alt="{{ $m->nama }}">
                        @else
                            <div class="w-full h-full bg-cloud flex items-center justify-center">
                                <i class="ph ph-user text-6xl text-steel"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div class="mb-4">
                            <span class="text-xs text-graphite font-semibold uppercase tracking-wider">Mahasiswa Aktif</span>
                            <h3 class="text-display-xs text-ink font-bold mt-1 line-clamp-1">{{ $m->nama }}</h3>
                            <p class="text-sm font-semibold text-primary mt-1">{{ $m->nim }}</p>
                        </div>
                        
                        @if($m->email)
                            <div class="pt-4 border-t border-fog flex items-center gap-2 text-xs text-charcoal truncate">
                                <i class="ph ph-envelope-simple text-base text-primary"></i>
                                <span class="truncate">{{ $m->email }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-cloud rounded-xl border border-fog">
                    <i class="ph ph-warning-circle text-4xl text-primary mb-3"></i>
                    <p class="text-body-emphasis text-ink">Tidak ada data mahasiswa ditemukan.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            {{ $mahasiswas->links() }}
        </div>
    </div>
</x-public-layout>