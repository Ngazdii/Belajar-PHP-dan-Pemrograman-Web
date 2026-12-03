<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanBukuRequest;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', Rule::in(Buku::KATEGORI)],
        ]);

        $q = trim($filter['q'] ?? '');
        $kategori = $filter['kategori'] ?? '';

        $buku = Buku::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($pencarian) use ($q) {
                    $pencarian->where('judul', 'like', '%'.$q.'%')
                        ->orWhere('kode', 'like', '%'.$q.'%')
                        ->orWhere('penulis', 'like', '%'.$q.'%');
                });
            })
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('judul')
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('buku.index', compact('buku', 'q', 'kategori'));
    }

    public function create()
    {
        return view('buku.create', ['buku' => new Buku()]);
    }

    public function store(SimpanBukuRequest $request)
    {
        Buku::create($request->validated());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(SimpanBukuRequest $request, Buku $buku)
    {
        $buku->update($request->validated());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}