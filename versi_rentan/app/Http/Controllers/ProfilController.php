<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfilRequest;
use App\Services\AesGcmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /**
     * Tampilkan halaman profil milik pengguna yang sedang login.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        $this->authorize('lihatTelepon', $user);

        return view('profil.show', [
            'user' => $user,
        ]);
    }

    /**
     * Perbarui nama dan nomor telepon (dienkripsi ulang dengan nonce baru).
     */
    public function update(UpdateProfilRequest $request, AesGcmService $aesGcm): RedirectResponse
    {
        $user = $request->user();
        $this->authorize('lihatTelepon', $user);

        $validated = $request->validated();

        $user->update([
            'name' => $validated['name'],
            'telepon_enc' => $aesGcm->encrypt($validated['telepon']),
        ]);

        return redirect()
            ->route('profil.show')
            ->with('status', 'Profil berhasil diperbarui.');
    }
}
