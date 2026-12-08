<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Buku</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            @if (Auth::user()->isAdmin())
                <div class="mb-4">
                    <a href="{{ route('buku.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase">Tambah Buku</a>
                </div>
            @endif

            <form method="GET" action="{{ route('buku.index') }}" class="mb-4 flex gap-2">
                <x-text-input name="q" type="search" class="block w-full" :value="$q" placeholder="Cari judul atau pengarang" />
                <x-primary-button type="submit">Cari</x-primary-button>
                @if ($q !== '')
                    <a href="{{ route('buku.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase">Reset</a>
                @endif
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengarang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($buku as $item)
                            <tr>
                                <td class="px-6 py-4">{{ $item->judul }}</td>
                                <td class="px-6 py-4">{{ $item->pengarang }}</td>
                                <td class="px-6 py-4">{{ $item->stok }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('buku.show', $item) }}" class="text-indigo-600">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $buku->links() }}</div>
        </div>
    </div>
</x-app-layout>
