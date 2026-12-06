<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAnggotaRequest;
use App\Models\User;
use App\Services\AesGcmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function index(): View
    {
        $anggota = User::query()
            ->orderBy('name')
            ->paginate(10);

        return view('anggota.index', compact('anggota'));
    }

    public function show(User $user): View
    {
        $this->authorize('lihatTelepon', $user);

        return view('anggota.show', ['anggota' => $user]);
    }

    public function update(UpdateAnggotaRequest $request, User $user, AesGcmService $aesGcm): RedirectResponse
    {
        $validated = $request->validated();
        $user->update([
            'name' => $validated['name'],
            'telepon_enc' => $aesGcm->encrypt($validated['telepon']),
        ]);

        return redirect()
            ->route('anggota.show', $user)
            ->with('status', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->is($user)) {
            return redirect()
                ->route('anggota.index')
                ->with('error', 'Admin tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('anggota.index')
            ->with('status', 'Anggota berhasil dihapus beserta riwayat peminjamannya.');
    }
}
