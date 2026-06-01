<x-public-layout title="Organisasi">
    <div class="max-w-7xl mx-auto py-20 px-6">
        <div class="text-center mb-16">
            <span class="text-xs font-semibold uppercase tracking-widest text-primary">Kepengurusan Resmi</span>
            <h1 class="text-display-lg text-ink mt-2 font-bold tracking-tight">Struktur Organisasi Kelas</h1>
            <p class="text-body-md text-charcoal mt-2 max-w-xl mx-auto">Pengurus kelas resmi G2025 yang bertanggung jawab memelihara keteraturan dan koordinasi informasi akademik.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($organisasi as $org)
                <!-- card-customer-story -->
                <div class="bg-canvas rounded-xl shadow-soft-lift border border-fog overflow-hidden hover:shadow-floating-modal transition duration-300 flex flex-col">
                    <div class="relative bg-cloud aspect-[16/10] overflow-hidden">
                        @if($org->foto)
                            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $org->foto) }}" alt="{{ $org->nama }}">
                        @else
                            <div class="w-full h-full bg-cloud flex items-center justify-center">
                                <i class="ph ph-users-three text-6xl text-steel"></i>
                            </div>
                        @endif
                        <div class="absolute bottom-4 left-4">
                            <span class="inline-block px-3 py-1 bg-primary text-on-ink text-xs font-bold uppercase tracking-wider rounded-xs shadow-soft-lift">
                                {{ $org->jabatan }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div class="space-y-3">
                            <h3 class="text-display-xs text-ink font-bold">{{ $org->nama }}</h3>
                            @if($org->deskripsi)
                                <p class="text-caption-md text-charcoal leading-relaxed">{{ $org->deskripsi }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-public-layout>