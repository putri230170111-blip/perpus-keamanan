@csrf

<div class="space-y-4">
    <div>
        <x-input-label for="judul" value="Judul" />
        <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul', $buku->judul ?? '')" required />
        <x-input-error :messages="$errors->get('judul')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="pengarang" value="Pengarang" />
        <x-text-input id="pengarang" name="pengarang" type="text" class="mt-1 block w-full" :value="old('pengarang', $buku->pengarang ?? '')" required />
        <x-input-error :messages="$errors->get('pengarang')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="penerbit" value="Penerbit" />
        <x-text-input id="penerbit" name="penerbit" type="text" class="mt-1 block w-full" :value="old('penerbit', $buku->penerbit ?? '')" />
        <x-input-error :messages="$errors->get('penerbit')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="tahun" value="Tahun" />
        <x-text-input id="tahun" name="tahun" type="number" class="mt-1 block w-full" :value="old('tahun', $buku->tahun ?? '')" />
        <x-input-error :messages="$errors->get('tahun')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="stok" value="Stok" />
        <x-text-input id="stok" name="stok" type="number" min="0" class="mt-1 block w-full" :value="old('stok', $buku->stok ?? 1)" required />
        <x-input-error :messages="$errors->get('stok')" class="mt-2" />
    </div>
</div>
