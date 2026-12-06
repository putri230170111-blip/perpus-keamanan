<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Models\Buku;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $pola = str_replace(['%', '_'], '', $q);

        $buku = Buku::query()
            ->when($q !== '', function ($query) use ($pola) {
                if ($pola === '') {
                    $query->where('id', '=', 0);

                    return;
                }

                $query->where(function ($query) use ($pola) {
                    $query->where('judul', 'like', '%'.$pola.'%')
                        ->orWhere('pengarang', 'like', '%'.$pola.'%');
                });
            })
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('buku', 'q'));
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
