<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-ink leading-tight tracking-tight uppercase">
            {{ __('Manajemen Organisasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-canvas border border-fog shadow-soft-lift rounded-xl overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-8 border-b border-fog pb-6">
                        <h3 class="text-display-xs text-ink font-bold">Daftar Organisasi</h3>
                        <a href="{{ route('admin.organisasi.create') }}" class="bg-primary text-on-ink text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-md hover:bg-primary-deep transition shadow-soft-lift flex items-center gap-2">
                            <i class="ph ph-plus text-sm"></i> Tambah Organisasi
                        </a>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-primary-soft border-l-4 border-primary text-primary-deep p-4 mb-6 rounded-r-md text-sm font-medium" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <div class="overflow-x-auto rounded-lg border border-fog">
                        <table class="min-w-full divide-y divide-fog">
                            <thead class="bg-cloud">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-graphite uppercase tracking-wider">No</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-graphite uppercase tracking-wider">Detail Data</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold text-graphite uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-canvas divide-y divide-fog">
                                @forelse($data as $item)
                                    <tr class="hover:bg-cloud transition duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-charcoal font-medium">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 text-sm text-ink">
                                            @if(isset($item->nama)) <p class="font-bold text-base text-ink">{{ $item->nama }}</p> @endif
                                            @if(isset($item->judul_tugas)) <p class="font-bold text-base text-ink">{{ $item->judul_tugas }}</p> @endif
                                            @if(isset($item->judul)) <p class="font-bold text-base text-ink">{{ $item->judul }}</p> @endif
                                            @if(isset($item->mata_kuliah)) <p class="font-bold text-base text-ink">{{ $item->mata_kuliah }}</p> @endif
                                            @if(isset($item->judul_foto)) <p class="font-bold text-base text-ink">{{ $item->judul_foto }}</p> @endif
                                            
                                            <div class="mt-2 flex flex-col gap-1 text-xs text-charcoal">
                                                @if(isset($item->nim)) <p class="font-semibold text-primary">NIM: {{ $item->nim }}</p> @endif
                                                @if(isset($item->jabatan)) <p class="font-semibold">Jabatan: {{ $item->jabatan }}</p> @endif
                                                @if(isset($item->dosen)) <p>Dosen: {{ $item->dosen }}</p> @endif
                                                @if(isset($item->hari)) <p>Hari: {{ $item->hari }} ({{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }})</p> @endif
                                                @if(isset($item->deadline)) <p class="font-bold text-bloom-deep">Deadline: {{ \Carbon\Carbon::parse($item->deadline)->translatedFormat('l, d M Y - H:i') }}</p> @endif
                                            </div>

                                            @if(isset($item->foto) && $item->foto) 
                                                <img src="{{ asset('storage/' . $item->foto) }}" class="h-14 mt-3 rounded-lg shadow-soft-lift border border-fog"> 
                                            @endif
                                            @if(isset($item->gambar) && $item->gambar) 
                                                <img src="{{ asset('storage/' . $item->gambar) }}" class="h-14 mt-3 rounded-lg shadow-soft-lift border border-fog"> 
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('admin.organisasi.edit', $item->id) }}" class="text-primary hover:text-primary-deep mr-4 transition"><i class="ph ph-pencil-simple text-xl"></i></a>
                                            <form action="{{ route('admin.organisasi.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini secara permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-bloom-deep hover:text-bloom-wine transition"><i class="ph ph-trash text-xl"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-center text-graphite font-medium">Belum ada data Organisasi terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6">
                        {{ $data->links() ?? '' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
