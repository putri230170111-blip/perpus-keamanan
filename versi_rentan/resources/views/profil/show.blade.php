<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profil Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-800 rounded-md text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Akun</h3>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Nama Lengkap</dt>
                        <dd class="font-medium text-gray-900">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Username</dt>
                        <dd class="font-medium text-gray-900">{{ $user->username }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Peran</dt>
                        <dd class="font-medium text-gray-900">{{ $user->role }}</dd>
                    </div>
                    @can('lihatTelepon', $user)
                        <div>
                            <dt class="text-gray-500">Nomor Telepon</dt>
                            <dd class="font-medium text-gray-900">{{ $user->teleponTerdekripsi() }}</dd>
                        </div>
                    @endcan
                </dl>
            </div>

            <div class="p-6 bg-white shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ubah Nama dan Nomor Telepon</h3>

                <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="name" :value="__('Nama Lengkap')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    @can('lihatTelepon', $user)
                        <div>
                            <x-input-label for="telepon" :value="__('Nomor Telepon')" />
                            <x-text-input id="telepon" name="telepon" type="tel" inputmode="numeric" class="mt-1 block w-full" :value="old('telepon', $user->teleponTerdekripsi())" required />
                            <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
                        </div>
                    @endcan

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
