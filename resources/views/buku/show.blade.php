<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $buku->judul }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><dt class="text-gray-500">Pengarang</dt><dd>{{ $buku->pengarang }}</dd></div>
                    <div><dt class="text-gray-500">Penerbit</dt><dd>{{ $buku->penerbit ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Tahun</dt><dd>{{ $buku->tahun ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Stok</dt><dd>{{ $buku->stok }}</dd></div>
                </dl>
            </div>

            @if (Auth::user()->isAdmin())
                <div class="flex gap-3">
                    <a href="{{ route('buku.edit', $buku) }}" class="px-4 py-2 bg-gray-800 text-white rounded text-sm">Ubah</a>
                    <form method="POST" action="{{ route('buku.destroy', $buku) }}" onsubmit="return confirm('Hapus buku ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded text-sm">Hapus</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
