<x-public-layout title="Jadwal">
    <div class="max-w-7xl mx-auto py-20 px-6">
        <div class="mb-12">
            <span class="text-xs font-semibold uppercase tracking-widest text-primary">Agenda Akademik</span>
            <h1 class="text-display-lg text-ink mt-2 font-bold tracking-tight">Jadwal Kuliah Mingguan</h1>
            <p class="text-body-md text-charcoal mt-2 max-w-xl">Rincian mata kuliah, jam perkuliahan, nama dosen pengampu, serta alokasi ruangan kelas.</p>
        </div>
        
        <div class="space-y-8">
            @forelse($jadwals as $hari => $list)
                <!-- Custom HP Band style for each day -->
                <div class="bg-canvas shadow-soft-lift rounded-xl overflow-hidden border border-fog">
                    <div class="bg-cloud px-6 py-4 border-b border-fog flex justify-between items-center">
                        <h3 class="text-display-xs text-ink font-bold uppercase flex items-center gap-2">
                            <i class="ph ph-calendar-blank text-primary"></i> {{ $hari }}
                        </h3>
                        <span class="text-xs font-semibold text-graphite uppercase tracking-wider">{{ count($list) }} Mata Kuliah</span>
                    </div>
                    
                    <div class="divide-y divide-fog">
                        @foreach($list as $j)
                            <div class="px-6 py-6 hover:bg-cloud transition flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="space-y-1">
                                    <h4 class="text-body-emphasis text-ink font-bold">{{ $j->mata_kuliah }}</h4>
                                    <p class="text-caption-md text-charcoal flex items-center gap-1.5">
                                        <i class="ph ph-chalkboard-teacher text-primary"></i> Dosen: {{ $j->dosen }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-4 text-xs bg-canvas border border-fog px-4 py-2.5 rounded-md shadow-soft-lift">
                                    <span class="flex items-center gap-1 font-bold text-primary">
                                        <i class="ph ph-clock"></i> {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                                    </span>
                                    <span class="text-steel">|</span>
                                    <span class="flex items-center gap-1 text-ink font-medium">
                                        <i class="ph ph-map-pin"></i> Ruang: {{ $j->ruangan }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-cloud rounded-xl border border-fog">
                    <i class="ph ph-calendar-x text-5xl text-steel mb-3 inline-block"></i>
                    <p class="text-body-emphasis text-ink">Jadwal kuliah belum di-input oleh admin.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-public-layout>