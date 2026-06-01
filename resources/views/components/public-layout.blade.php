@props(['title' => 'G2025'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title !== 'G2025' ? $title . ' - G2025' : 'G2025' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Fonts (Inter Google Font) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Phosphor Icons -->
        <script src="https://unpkg.com/@phosphor-icons/web"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-ink bg-canvas">
        <!-- Utility Strip -->
        <div class="bg-ink text-on-ink h-[36px] flex items-center justify-between px-6 text-xs border-b border-ink-soft">
            <div class="flex items-center gap-4">
                <span class="font-semibold tracking-wider text-primary-soft uppercase">Portal Resmi</span>
                <span class="text-steel">|</span>
                <span class="text-steel">Mahasiswa Kelas G2025</span>
            </div>
            <div class="flex items-center gap-6">
                @auth
                    <span class="text-steel">Halo, {{ Auth::user()->name }}</span>
                @else
                    <span class="text-steel">Pengumuman Terkini</span>
                @endauth
            </div>
        </div>

        <!-- Top Navigation Bar -->
        <nav class="bg-canvas h-[64px] border-b border-fog sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 h-full flex justify-between items-center">
                <div class="flex items-center gap-8 h-full">
                    <!-- Application Logo -->
                    <a href="{{ route('public.beranda') }}" class="shrink-0 flex items-center">
                        <x-application-logo class="block h-10 w-auto" />
                    </a>

                    <!-- Middle Category List -->
                    <div class="hidden md:flex h-full items-center space-x-6">
                        @php
                            $links = [
                                'public.beranda' => 'Beranda',
                                'public.organisasi' => 'Organisasi',
                                'public.mahasiswa' => 'Mahasiswa',
                                'public.jadwal' => 'Jadwal',
                                'public.tugas' => 'Tugas',
                                'public.pengumuman' => 'Pengumuman',
                                'public.galeri' => 'Galeri',
                            ];
                        @endphp
                        @foreach($links as $route => $label)
                            @php
                                $isActive = request()->routeIs($route);
                            @endphp
                            <a href="{{ route($route) }}" class="h-full inline-flex items-center px-2 text-sm font-medium tracking-wide transition-colors duration-200 {{ $isActive ? 'text-primary border-b-2 border-primary' : 'text-ink hover:text-primary' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Right slot (Login/Dashboard) -->
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="bg-primary text-on-ink text-xs font-semibold uppercase tracking-wider px-5 py-2.5 rounded-md hover:bg-primary-deep transition shadow-soft-lift">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="border border-ink text-ink text-xs font-semibold uppercase tracking-wider px-5 py-2.5 rounded-md hover:bg-cloud transition">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="min-h-screen">
            {{ $slot }}
        </main>

        <!-- Footer Dark Navy Slab -->
        <footer class="bg-ink text-on-ink pt-16 pb-12 mt-section">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div>
                        <h3 class="text-white text-lg font-bold tracking-tight mb-4">Kelas G2025</h3>
                        <p class="text-steel text-sm leading-relaxed">
                            Platform integrasi resmi untuk mempermudah koordinasi, berbagi jadwal kuliah, monitoring tugas, dan penyebaran pengumuman penting kelas.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-semibold uppercase tracking-wider mb-4">Navigasi Utama</h4>
                        <ul class="space-y-2.5 text-sm text-steel">
                            <li><a href="{{ route('public.beranda') }}" class="hover:text-white transition">Beranda</a></li>
                            <li><a href="{{ route('public.organisasi') }}" class="hover:text-white transition">Organisasi Kelas</a></li>
                            <li><a href="{{ route('public.mahasiswa') }}" class="hover:text-white transition">Data Mahasiswa</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-semibold uppercase tracking-wider mb-4">Akademik</h4>
                        <ul class="space-y-2.5 text-sm text-steel">
                            <li><a href="{{ route('public.jadwal') }}" class="hover:text-white transition">Jadwal Kuliah</a></li>
                            <li><a href="{{ route('public.tugas') }}" class="hover:text-white transition">Tugas & Deadline</a></li>
                            <li><a href="{{ route('public.pengumuman') }}" class="hover:text-white transition">Pengumuman Resmi</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-white text-sm font-semibold uppercase tracking-wider mb-4">Dokumentasi</h4>
                        <ul class="space-y-2.5 text-sm text-steel">
                            <li><a href="{{ route('public.galeri') }}" class="hover:text-white transition">Galeri Momen</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Akses Pengurus (Login)</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Footer Bottom Strip -->
                <div class="border-t border-ink-soft pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-steel gap-4">
                    <div>
                        &copy; {{ date('Y') }} AHMAD MAKI ASRUL SANI. Rancang Bangun Website Informasi Kelas Mahasiswa.
                    </div>
                    <div class="flex items-center gap-6">
                        <span class="hover:text-white transition cursor-pointer">Syarat & Ketentuan</span>
                        <span class="hover:text-white transition cursor-pointer">Kebijakan Privasi</span>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
