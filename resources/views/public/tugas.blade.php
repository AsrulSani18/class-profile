<x-public-layout title="Tugas">
    <div class="max-w-7xl mx-auto py-20 px-6">
        <div class="mb-12">
            <span class="text-xs font-semibold uppercase tracking-widest text-primary">Monitoring Tugas</span>
            <h1 class="text-display-lg text-ink mt-2 font-bold tracking-tight">Tugas & Deadline Mandiri</h1>
            <p class="text-body-md text-charcoal mt-2 max-w-xl">Daftar tugas perkuliahan teraktif. Cermati sisa waktu dan deadline pengumpulan tugas Anda.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse($tugas as $t)
                @php
                    $deadline = \Carbon\Carbon::parse($t->deadline);
                    $now = \Carbon\Carbon::now();
                    
                    if ($now->greaterThan($deadline)) {
                        $status = 'Selesai';
                        $cardClass = 'bg-cloud border-steel';
                        $badgeClass = 'bg-steel text-ink-deep';
                        $icon = 'ph-check-circle text-ink-deep';
                    } elseif ($now->diffInDays($deadline, false) <= 2) {
                        $status = 'Mendekati Deadline';
                        $cardClass = 'bg-bloom-rose border-bloom-deep shadow-soft-lift animate-pulse';
                        $badgeClass = 'bg-bloom-coral text-on-ink';
                        $icon = 'ph-warning-circle text-on-ink';
                    } else {
                        $status = 'Aktif';
                        $cardClass = 'bg-canvas border-primary-soft shadow-soft-lift';
                        $badgeClass = 'bg-primary-soft text-primary';
                        $icon = 'ph-clock text-primary';
                    }
                @endphp
                
                <!-- card-pricing-tier-featured style -->
                <div class="border-t-4 rounded-b-xl border-l border-r border-b p-8 flex flex-col justify-between h-full relative {{ $cardClass }}">
                    <div class="absolute top-6 right-6">
                        <span class="inline-flex items-center px-3 py-1 rounded-xs text-xs font-bold uppercase tracking-wider {{ $badgeClass }}">
                            <i class="ph {{ $icon }} mr-1.5 text-sm"></i> {{ $status }}
                        </span>
                    </div>
                    
                    <div>
                        <span class="text-xs font-semibold text-graphite uppercase tracking-widest">{{ $t->mata_kuliah }}</span>
                        <h3 class="text-display-xs text-ink font-bold mt-2 mb-4 leading-tight">{{ $t->judul_tugas }}</h3>
                        <p class="text-caption-md text-charcoal leading-relaxed mb-6">{{ $t->deskripsi }}</p>
                    </div>
                    
                    <div class="pt-6 border-t border-fog flex items-center justify-between text-xs text-graphite">
                        <div class="flex items-center font-bold {{ $status == 'Mendekati Deadline' ? 'text-bloom-deep' : 'text-primary' }}">
                            <i class="ph ph-calendar-check mr-2 text-base"></i>
                            Batas Akhir: {{ $deadline->translatedFormat('l, d F Y - H:i') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-cloud rounded-xl border border-fog">
                    <i class="ph ph-confetti text-5xl text-primary mb-3"></i>
                    <p class="text-body-emphasis text-ink">Tidak ada penugasan terdaftar untuk saat ini.</p>
                </div>
            @endforelse
        </div>
        
        <div class="mt-12">
            {{ $tugas->links() }}
        </div>
    </div>
</x-public-layout>