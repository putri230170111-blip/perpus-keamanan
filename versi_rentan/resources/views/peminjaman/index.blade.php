<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="mb-4">
                <a href="{{ route('peminjaman.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase">Tambah Peminjaman</a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @if (Auth::user()->isAdmin())
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Anggota</th>
                            @endif
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($peminjaman as $item)
                            <tr>
                                @if (Auth::user()->isAdmin())
                                    <td class="px-6 py-4">{{ $item->user->name }}</td>
                                @endif
                                <td class="px-6 py-4">{{ $item->buku->judul }}</td>
                                <td class="px-6 py-4">{{ $item->tanggal_pinjam->format('d-m-Y') }}</td>
                                <td class="px-6 py-4">{{ $item->status }}</td>
                                {{-- RENTAN, JANGAN DIPAKAI: keluaran tidak di-escape membuka celah XSS (T-19) --}}
                                <td class="px-6 py-4">{!! $item->catatan !!}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('peminjaman.show', $item) }}" class="text-indigo-600">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $peminjaman->links() }}</div>
        </div>
    </div>
</x-app-layout>
