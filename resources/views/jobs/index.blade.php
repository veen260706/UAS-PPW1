<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Lowongan Kerja') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Alert Success --}}
                    @if (session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    {{-- Header dengan Tombol Tambah dan Form Pencarian --}}
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                        <div>
                            <a href="{{ route('jobs.create') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                Tambah Lowongan
                            </a>
                        </div>

                        {{-- FORM PENCARIAN --}}
                        <form method="GET" action="{{ route('jobs.index') }}" class="flex gap-2 w-full md:w-auto">
                            <input 
                                type="text" 
                                name="search" 
                                value="{{ $search ?? '' }}"
                                placeholder="Cari judul atau perusahaan..." 
                                class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm w-full md:w-80"
                            >
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Cari
                            </button>
                            @if($search)
                                <a href="{{ route('jobs.index') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    {{-- INFO HASIL PENCARIAN --}}
                    @if($search)
                        <div class="mb-4 text-sm text-gray-600">
                            Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong> 
                            ({{ $jobs->total() }} hasil ditemukan)
                        </div>
                    @endif
                        <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Judul</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Perusahaan</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Lokasi</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gaji</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Logo</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($jobs as $job)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->title }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->company }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->location }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->salary }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            @if($job->logo)
                                            <img src="{{ asset('storage/' . $job->logo) }}"
                                                alt="Logo {{ $job->company }}"
                                                class="h-12 w-12 rounded object-cover"
                                                width="100px" />
                                            @else
                                            <span class="text-xs text-gray-400">Tidak ada logo</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('jobs.show', $job->id) }}"
                                                    class="inline-flex items-center rounded-md border border-transparent bg-yellow-500 px-3 py-1 text-xs font-semibold transition hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                                                    Show
                                                </a>
                                                {{-- Jika Admin --}}
                                                @if(Auth::check() && Auth::user()->role === 'admin')
                                                <a href="{{ route('applications.job.index', $job->id) }}"
                                                    class="inline-flex items-center rounded-md border border-transparent bg-yellow-500 px-3 py-1 text-xs font-semibold transition hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                                                    Daftar Pelamar
                                                </a>
                                                <a href="{{ route('jobs.edit', $job->id) }}"
                                                    class="inline-flex items-center rounded-md border border-transparent bg-yellow-500 px-3 py-1 text-xs font-semibold transition hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                                                    Edit
                                                </a>
                                                <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Hapus data?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center rounded-md border border-transparent bg-red-600 px-3 py-1 text-xs font-semibold transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">
                                                        Hapus
                                                    </button>
                                                </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            @if($search)
                                                Tidak ada lowongan dengan kata kunci "{{ $search }}"
                                            @else
                                                Belum ada lowongan kerja.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION LINKS --}}
                    <div class="mt-6">
                        {{ $jobs->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>