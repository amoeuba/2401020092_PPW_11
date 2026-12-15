<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'integer', 'exists:kategoris,id'],
        ]);

        $cari = trim((string) ($filter['cari'] ?? ''));
        $kategoriId = $filter['kategori_id'] ?? null;

        $kategoris = Kategori::orderBy('nama')->get();

        $bukus = Buku::with('kategori')
            ->when($cari !== '', fn ($q) =>
                $q->where('judul', 'like', '%' . $cari . '%'))
            ->when($kategoriId, fn ($q, $id) =>
                $q->where('kategori_id', $id))
            ->orderBy('kode')
            ->get();

        return view('buku.index', compact(
            'bukus', 'kategoris', 'cari', 'kategoriId'
        ));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('buku.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:bukus,kode'],
            'judul' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'integer', 'exists:kategoris,id'],
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('status', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku): View
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('buku.edit', compact('buku', 'kategoris'));
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('bukus', 'kode')->ignore($buku->id),
            ],
            'judul' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'integer', 'exists:kategoris,id'],
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('status', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('status', 'Buku berhasil dihapus.');
    }
}