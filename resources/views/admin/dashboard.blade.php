<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-ink leading-tight tracking-tight uppercase">
            {{ __('Dashboard Admin G2025') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <!-- Card 1 -->
                <div class="bg-canvas border-l-4 border-primary rounded-r-xl border-t border-b border-r border-fog shadow-soft-lift">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-graphite uppercase tracking-wider">Jumlah Mahasiswa</p>
                            <p class="text-display-sm font-bold text-ink mt-1">{{ $jumlahMahasiswa }}</p>
                        </div>
                        <div class="w-12 h-12 bg-primary-soft rounded-lg flex items-center justify-center">
                            <i class="ph ph-users text-2xl text-primary"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-canvas border-l-4 border-primary rounded-r-xl border-t border-b border-r border-fog shadow-soft-lift">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-graphite uppercase tracking-wider">Pengumuman</p>
                            <p class="text-display-sm font-bold text-ink mt-1">{{ $jumlahPengumuman }}</p>
                        </div>
                        <div class="w-12 h-12 bg-primary-soft rounded-lg flex items-center justify-center">
                            <i class="ph ph-megaphone text-2xl text-primary"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-canvas border-l-4 border-bloom-deep rounded-r-xl border-t border-b border-r border-fog shadow-soft-lift">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-graphite uppercase tracking-wider">Tugas Aktif</p>
                            <p class="text-display-sm font-bold text-ink mt-1">{{ $jumlahTugasAktif }}</p>
                        </div>
                        <div class="w-12 h-12 bg-bloom-rose rounded-lg flex items-center justify-center">
                            <i class="ph ph-notebook text-2xl text-bloom-deep"></i>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="bg-canvas border-l-4 border-primary rounded-r-xl border-t border-b border-r border-fog shadow-soft-lift">
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-graphite uppercase tracking-wider">Mata Kuliah</p>
                            <p class="text-display-sm font-bold text-ink mt-1">{{ $jumlahMataKuliah }}</p>
                        </div>
                        <div class="w-12 h-12 bg-primary-soft rounded-lg flex items-center justify-center">
                            <i class="ph ph-books text-2xl text-primary"></i>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Menus -->
            <div class="bg-canvas border border-fog shadow-soft-lift rounded-xl overflow-hidden mb-8">
                <div class="p-8">
                    <h3 class="text-display-xs text-ink font-bold mb-6 flex items-center gap-2 border-b border-fog pb-4">
                        <i class="ph ph-squares-four text-primary"></i> Akses Panel Menu Utama
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        <a href="{{ route('admin.mahasiswa.index') }}" class="flex flex-col items-center justify-center p-6 bg-cloud rounded-lg hover:bg-primary-soft hover:border-primary-bright border border-fog transition duration-200 shadow-soft-lift group">
                            <i class="ph ph-users text-3xl text-primary mb-3 group-hover:scale-105 transition"></i>
                            <span class="font-bold text-xs uppercase tracking-wider text-ink">Mahasiswa</span>
                        </a>
                        <a href="{{ route('admin.organisasi.index') }}" class="flex flex-col items-center justify-center p-6 bg-cloud rounded-lg hover:bg-primary-soft hover:border-primary-bright border border-fog transition duration-200 shadow-soft-lift group">
                            <i class="ph ph-tree-structure text-3xl text-primary mb-3 group-hover:scale-105 transition"></i>
                            <span class="font-bold text-xs uppercase tracking-wider text-ink">Organisasi</span>
                        </a>
                        <a href="{{ route('admin.jadwal.index') }}" class="flex flex-col items-center justify-center p-6 bg-cloud rounded-lg hover:bg-primary-soft hover:border-primary-bright border border-fog transition duration-200 shadow-soft-lift group">
                            <i class="ph ph-calendar text-3xl text-primary mb-3 group-hover:scale-105 transition"></i>
                            <span class="font-bold text-xs uppercase tracking-wider text-ink">Jadwal Kuliah</span>
                        </a>
                        <a href="{{ route('admin.tugas.index') }}" class="flex flex-col items-center justify-center p-6 bg-cloud rounded-lg hover:bg-primary-soft hover:border-primary-bright border border-fog transition duration-200 shadow-soft-lift group">
                            <i class="ph ph-notebook text-3xl text-primary mb-3 group-hover:scale-105 transition"></i>
                            <span class="font-bold text-xs uppercase tracking-wider text-ink">Tugas</span>
                        </a>
                        <a href="{{ route('admin.pengumuman.index') }}" class="flex flex-col items-center justify-center p-6 bg-cloud rounded-lg hover:bg-primary-soft hover:border-primary-bright border border-fog transition duration-200 shadow-soft-lift group">
                            <i class="ph ph-megaphone text-3xl text-primary mb-3 group-hover:scale-105 transition"></i>
                            <span class="font-bold text-xs uppercase tracking-wider text-ink">Pengumuman</span>
                        </a>
                        <a href="{{ route('admin.galeri.index') }}" class="flex flex-col items-center justify-center p-6 bg-cloud rounded-lg hover:bg-primary-soft hover:border-primary-bright border border-fog transition duration-200 shadow-soft-lift group">
                            <i class="ph ph-image text-3xl text-primary mb-3 group-hover:scale-105 transition"></i>
                            <span class="font-bold text-xs uppercase tracking-wider text-ink">Galeri</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end">
                 <a href="{{ route('public.beranda') }}" target="_blank" class="inline-flex items-center px-6 py-3 bg-primary text-on-ink text-xs font-bold uppercase tracking-wider rounded-md hover:bg-primary-deep transition shadow-soft-lift cursor-pointer">
                    <i class="ph ph-arrow-square-out mr-2 text-base"></i> Lihat Halaman Publik
                 </a>
            </div>
        </div>
    </div>
</x-app-layout>
