<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AesGcmService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman registrasi anggota.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran anggota baru dengan enkripsi telepon dan hash password bcrypt.
     *
     * @throws ValidationException
     */
    public function store(Request $request, AesGcmService $aesGcm): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', 'unique:'.User::class],
            'telepon' => ['required', 'string', 'digits_between:8,15'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)],
        ]);

        // Role selalu ditetapkan sebagai anggota dan tidak pernah diambil dari input.
        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'telepon_enc' => $aesGcm->encrypt($validated['telepon']),
        ]);
        $user->role = 'anggota';
        $user->save();

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
