<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Requests\UpdatePeminjamanRequest;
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

    public function show(Peminjaman $peminjaman): View
    {
        // RENTAN, JANGAN DIPAKAI: tanpa pemeriksaan kepemilikan membuka celah IDOR (T-20)
        $peminjaman->load(['buku', 'user']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman): View
    {
        // RENTAN, JANGAN DIPAKAI: tanpa pemeriksaan kepemilikan membuka celah IDOR (T-20)
        $peminjaman->load(['buku', 'user']);

        return view('peminjaman.edit', compact('peminjaman'));
    }

    public function update(UpdatePeminjamanRequest $request, Peminjaman $peminjaman): RedirectResponse
    {
        // RENTAN, JANGAN DIPAKAI: tanpa pemeriksaan kepemilikan membuka celah IDOR (T-20)
        $validated = $request->validated();

        try {
            DB::transaction(function () use ($validated, $peminjaman, $request) {
                $peminjaman = Peminjaman::query()
                    ->with('buku')
                    ->whereKey($peminjaman->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $buku = Buku::query()
                    ->whereKey($peminjaman->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $statusLama = $peminjaman->status;
                $statusBaru = $request->user()->isAdmin()
                    ? ($validated['status'] ?? $statusLama)
                    : $statusLama;

                if ($statusLama === 'dipinjam' && $statusBaru === 'dikembalikan') {
                    $peminjaman->tanggal_kembali = now()->toDateString();
                    $buku->increment('stok');
                } elseif ($statusLama === 'dikembalikan' && $statusBaru === 'dipinjam') {
                    if ($buku->stok < 1) {
                        throw new RuntimeException('Stok buku habis.');
                    }

                    $peminjaman->tanggal_kembali = null;
                    $buku->decrement('stok');
                }

                $peminjaman->catatan = $validated['catatan'] ?? null;
                $peminjaman->status = $statusBaru;
                $peminjaman->save();
            });
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('peminjaman.edit', $peminjaman)
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('peminjaman.show', $peminjaman)
            ->with('status', 'Peminjaman berhasil diperbarui.');
    }

    public function kembalikan(Peminjaman $peminjaman): RedirectResponse
    {
        // RENTAN, JANGAN DIPAKAI: tanpa pemeriksaan kepemilikan membuka celah IDOR (T-20)
        DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::query()
                ->whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status === 'dipinjam') {
                $buku = Buku::query()
                    ->whereKey($peminjaman->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $peminjaman->status = 'dikembalikan';
                $peminjaman->tanggal_kembali = now()->toDateString();
                $peminjaman->save();
                $buku->increment('stok');
            }
        });

        return redirect()
            ->route('peminjaman.show', $peminjaman)
            ->with('status', 'Buku berhasil dikembalikan.');
    }

    public function destroy(Peminjaman $peminjaman): RedirectResponse
    {
        // RENTAN, JANGAN DIPAKAI: tanpa pemeriksaan kepemilikan membuka celah IDOR (T-20)
        DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::query()
                ->whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status === 'dipinjam') {
                $buku = Buku::query()
                    ->whereKey($peminjaman->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $buku->increment('stok');
            }

            $peminjaman->delete();
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('status', 'Peminjaman berhasil dihapus.');
    }
}
