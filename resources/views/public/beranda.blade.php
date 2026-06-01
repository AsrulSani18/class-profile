<x-public-layout title="Beranda">
    <!-- Hero Banner Section -->
    <div class="relative bg-canvas overflow-hidden py-20 px-6 border-b border-fog">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-12 relative">
            <!-- Decorative Blue Chevrons (HP Slash Motif) -->
            <div class="absolute left-[-40px] top-1/2 -translate-y-1/2 w-4 h-64 bg-primary transform -skew-x-[25deg] opacity-20 hidden lg:block"></div>
            <div class="absolute left-[-20px] top-1/2 -translate-y-1/2 w-4 h-64 bg-primary transform -skew-x-[25deg] opacity-40 hidden lg:block"></div>
            
            <div class="flex-1 space-y-6 z-10">
                <span class="inline-block px-3 py-1 bg-bloom-rose text-bloom-deep text-xs font-bold uppercase tracking-wider rounded-xs">
                    Portal Informasi Kelas
                </span>
                <h1 class="text-display-xl md:text-display-xxl tracking-tighter text-ink font-bold leading-none">
                    Sistem Informasi <br/>
                    <span class="text-primary">Kelas G2025</span>
                </h1>
                <p class="text-body-lg text-charcoal max-w-xl">
                    Pusat koordinasi, informasi jadwal perkuliahan, rincian tugas mandiri dan kelompok, serta pengumuman resmi terintegrasi.
                </p>
                <div class="flex items-center gap-4 pt-4">
                    <a href="{{ route('public.tugas') }}" class="bg-primary text-on-ink text-xs font-semibold uppercase tracking-wider px-6 py-3 rounded-md hover:bg-primary-deep transition shadow-soft-lift">
                        Lihat Tugas & Deadline
                    </a>
                    <a href="{{ route('public.jadwal') }}" class="border border-steel text-ink text-xs font-semibold uppercase tracking-wider px-6 py-3 rounded-md hover:bg-cloud transition">
                        Jadwal Kuliah
                    </a>
                </div>
            </div>
            
            <div class="flex-1 relative z-10">
                <!-- Frame with soft 16px corner -->
                <div class="rounded-xl overflow-hidden shadow-soft-lift bg-cloud border border-fog p-4">
                    <img class="w-full h-[320px] object-cover rounded-lg" src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80" alt="Students Collaboration">
                </div>
                <!-- HP Slash Accent behind image -->
                <div class="absolute right-[-20px] bottom-[-20px] w-8 h-48 bg-primary transform -skew-x-[25deg] z-[-1] hidden md:block"></div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards Section -->
    <div class="bg-cloud py-16 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <span class="text-xs font-semibold uppercase tracking-widest text-primary">Overview Sistem</span>
                <h2 class="text-display-md text-ink mt-2 font-bold tracking-tight">Navigasi Cepat Informasi</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- card-category-icon -->
                <a href="{{ route('public.mahasiswa') }}" class="bg-canvas p-8 rounded-xl shadow-soft-lift border border-fog hover:-translate-y-1 transition duration-300 flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-primary-soft rounded-lg flex items-center justify-center mb-6">
                        <i class="ph ph-users text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-display-xs text-ink font-bold mb-2">Mahasiswa</h3>
                    <p class="text-price-md font-bold text-primary mb-2">{{ $stats['mahasiswa'] }}</p>
                    <p class="text-caption-md text-charcoal">Data mahasiswa kelas terdaftar dan informasi kontak resmi.</p>
                </a>

                <a href="{{ route('public.tugas') }}" class="bg-canvas p-8 rounded-xl shadow-soft-lift border border-fog hover:-translate-y-1 transition duration-300 flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-primary-soft rounded-lg flex items-center justify-center mb-6">
                        <i class="ph ph-notebook text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-display-xs text-ink font-bold mb-2">Tugas Aktif</h3>
                    <p class="text-price-md font-bold text-bloom-deep mb-2">{{ $stats['tugas_aktif'] }}</p>
                    <p class="text-caption-md text-charcoal">Tugas perkuliahan yang belum melewati deadline pengumpulan.</p>
                </a>

                <a href="{{ route('public.pengumuman') }}" class="bg-canvas p-8 rounded-xl shadow-soft-lift border border-fog hover:-translate-y-1 transition duration-300 flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-primary-soft rounded-lg flex items-center justify-center mb-6">
                        <i class="ph ph-megaphone text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-display-xs text-ink font-bold mb-2">Pengumuman</h3>
                    <p class="text-price-md font-bold text-primary mb-2">{{ $stats['pengumuman'] }}</p>
                    <p class="text-caption-md text-charcoal">Informasi penting, intisari rapat kelas, dan imbauan penting.</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Dark Navy Slab: "Trending laptops" / Testimonial band prelude -->
    <div class="bg-ink text-on-ink py-20 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="space-y-4 max-w-xl">
                <span class="text-xs font-bold uppercase tracking-widest text-primary-bright">Pemberitahuan Cepat</span>
                <h2 class="text-display-lg text-white font-bold leading-none tracking-tight">Ketinggalan Info Perkuliahan?</h2>
                <p class="text-body-md text-steel">
                    Jangan khawatir! Akses langsung dokumen dan materi belajar yang dibagikan oleh pengurus kelas secara praktis dalam satu klik melalui portal dashboard pengurus.
                </p>
            </div>
            <div>
                <a href="{{ route('login') }}" class="bg-primary-bright text-on-ink text-xs font-bold uppercase tracking-wider px-8 py-4 rounded-md hover:bg-primary transition block text-center shadow-soft-lift">
                    Masuk ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-public-layout>