<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class PeminjamanController extends Controller
{
    public function index(): View
    {
        $peminjaman = Peminjaman::query()
            ->with(['buku', 'user'])
            ->when(! auth()->user()->isAdmin(), function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest('tanggal_pinjam')
            ->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create(): View
    {
        $buku = Buku::query()
            ->where('stok', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('peminjaman.create', compact('buku'));
    }

    public function store(StorePeminjamanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $request) {
                $buku = Buku::query()
                    ->whereKey($validated['buku_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($buku->stok < 1) {
                    throw new RuntimeException('Stok buku habis.');
                }

                Peminjaman::create([
                    'user_id' => $request->user()->id,
                    'buku_id' => $buku->id,
                    'tanggal_pinjam' => now()->toDateString(),
                    'tanggal_kembali' => null,
                    'status' => 'dipinjam',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                $buku->decrement('stok');
            });
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('peminjaman.create')
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('peminjaman.index')
            ->with('status', 'Peminjaman berhasil dicatat.');
    }
}
