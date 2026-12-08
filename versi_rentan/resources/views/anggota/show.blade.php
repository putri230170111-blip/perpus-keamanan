<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Anggota</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            @can('lihatTelepon', $anggota)
                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div><dt class="text-gray-500">Nama</dt><dd>{{ $anggota->name }}</dd></div>
                        <div><dt class="text-gray-500">Username</dt><dd>{{ $anggota->username }}</dd></div>
                        <div><dt class="text-gray-500">Peran</dt><dd>{{ $anggota->role }}</dd></div>
                        <div><dt class="text-gray-500">Nomor Telepon</dt><dd>{{ $anggota->teleponTerdekripsi() }}</dd></div>
                    </dl>
                </div>

                <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                    <h3 class="text-lg font-medium mb-4">Ubah Data Anggota</h3>
                    <form method="POST" action="{{ route('anggota.update', $anggota) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="name" value="Nama" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $anggota->name)" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="telepon" value="Nomor Telepon" />
                            <x-text-input id="telepon" name="telepon" type="tel" class="mt-1 block w-full" :value="old('telepon', $anggota->teleponTerdekripsi())" required />
                            <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                        </div>

                        <x-primary-button>Simpan Perubahan</x-primary-button>
                    </form>
                </div>

                @if (! Auth::user()->is($anggota))
                    <form method="POST" action="{{ route('anggota.destroy', $anggota) }}" onsubmit="return confirm('Hapus anggota beserta riwayat peminjamannya?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded text-sm">Hapus Anggota</button>
                    </form>
                @endif
            @endcan
        </div>
    </div>
</x-app-layout>
