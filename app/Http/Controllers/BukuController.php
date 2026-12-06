<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Models\Buku;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(): View
    {
        $buku = Buku::query()->orderBy('judul')->paginate(10);

        return view('buku.index', compact('buku'));
    }

    public function show(Buku $buku): View
    {
        return view('buku.show', compact('buku'));
    }

    public function create(): View
    {
        return view('buku.create');
    }

    public function store(StoreBukuRequest $request): RedirectResponse
    {
        $buku = Buku::create($request->validated());

        return redirect()
            ->route('buku.show', $buku)
            ->with('status', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku): View
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(UpdateBukuRequest $request, Buku $buku): RedirectResponse
    {
        $buku->update($request->validated());

        return redirect()
            ->route('buku.show', $buku)
            ->with('status', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        try {
            $buku->delete();
        } catch (QueryException) {
            return redirect()
                ->route('buku.index')
                ->with('error', 'Buku tidak dapat dihapus karena masih memiliki riwayat peminjaman.');
        }

        return redirect()
            ->route('buku.index')
            ->with('status', 'Buku berhasil dihapus.');
    }
}
