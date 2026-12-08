<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg space-y-4">
                @if (session('status'))
                    <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('status') }}</div>
                @endif

                @if (Auth::user()->isAdmin())
                    <p><strong>Anggota:</strong> {{ $peminjaman->user->name }}</p>
                @endif
                <p><strong>Buku:</strong> {{ $peminjaman->buku->judul }}</p>
                <p><strong>Tanggal pinjam:</strong> {{ $peminjaman->tanggal_pinjam->format('d-m-Y') }}</p>
                <p><strong>Tanggal kembali:</strong> {{ $peminjaman->tanggal_kembali?->format('d-m-Y') ?? '-' }}</p>
                <p><strong>Status:</strong> {{ $peminjaman->status }}</p>
                {{-- RENTAN, JANGAN DIPAKAI: keluaran tidak di-escape membuka celah XSS (T-19) --}}
                <p><strong>Catatan:</strong> {!! $peminjaman->catatan ?? '-' !!}</p>

                <div class="flex gap-3">
                    <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase">Ubah</a>

                    @if ($peminjaman->status === 'dipinjam')
                        <form method="POST" action="{{ route('peminjaman.kembalikan', $peminjaman) }}">
                            @csrf
                            <x-primary-button>Kembalikan</x-primary-button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('peminjaman.destroy', $peminjaman) }}" onsubmit="return confirm('Hapus peminjaman ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
