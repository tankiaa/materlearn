<?php

namespace App\Http\Controllers;

use App\Models\KategoriMateri;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriMateriController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriMateri::withCount('materi');

        if ($request->filled('search')) {
            $query->where('nama_kategori', 'like', '%' . $request->search . '%');
        }

        $kategori = $query->orderBy('nama_kategori', 'asc')->paginate(5)->withQueryString();

        return view('kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:80|unique:kategori_materi,nama_kategori',
            'keterangan' => 'nullable|string',
        ]);

        KategoriMateri::create($validated);

        return redirect()->route('kategori.index')->with('success', 'Kategori materi baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriMateri::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriMateri::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => [
                'required', 'string', 'max:80',
                Rule::unique('kategori_materi', 'nama_kategori')->ignore($kategori->id),
            ],
            'keterangan' => 'nullable|string',
        ]);

        $kategori->update($validated);

        return redirect()->route('kategori.index')->with('success', 'Kategori materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriMateri::findOrFail($id);

        try {
            $kategori->delete();
            return redirect()->route('kategori.index')->with('success', 'Kategori materi berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('kategori.index')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh materi.');
        }
    }
}