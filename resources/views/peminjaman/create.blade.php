<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                @if (session('error'))
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded">{{ session('error') }}</div>
                @endif

                @if ($buku->isEmpty())
                    <p class="text-gray-700">Tidak ada buku dengan stok tersedia.</p>
                @else
                    <form method="POST" action="{{ route('peminjaman.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="buku_id" value="Buku" />
                            <select id="buku_id" name="buku_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Pilih buku</option>
                                @foreach ($buku as $item)
                                    <option value="{{ $item->id }}" @selected(old('buku_id') == $item->id)>
                                        {{ $item->judul }} (stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('buku_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="catatan" value="Catatan" />
                            <textarea id="catatan" name="catatan" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('catatan') }}</textarea>
                            <x-input-error :messages="$errors->get('catatan')" class="mt-2" />
                        </div>

                        <x-primary-button>Simpan</x-primary-button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
