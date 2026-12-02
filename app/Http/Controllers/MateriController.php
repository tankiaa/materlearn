<?php

namespace App\Http\Controllers;

use App\Models\KategoriMateri;
use App\Models\MataPelajaran;
use App\Models\Materi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $query = Materi::with(['mataPelajaran', 'kategoriMateri', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_materi', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        if ($request->filled('kategori_materi_id')) {
            $query->where('kategori_materi_id', $request->kategori_materi_id);
        }

        $materi = $query->latest('tanggal_upload')->latest('id')->paginate(5)->withQueryString();
        $mapelList = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $kategoriList = KategoriMateri::orderBy('nama_kategori', 'asc')->get();

        return view('materi.index', compact('materi', 'mapelList', 'kategoriList'));
    }

    public function create()
    {
        $mapelList = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $kategoriList = KategoriMateri::orderBy('nama_kategori', 'asc')->get();

        return view('materi.create', compact('mapelList', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_materi' => 'required|string|max:150',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_materi_id' => 'required|exists:kategori_materi,id',
            'tanggal_upload' => 'required|date',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'required|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ], [
            'file_materi.required' => 'File materi wajib diunggah.',
            'file_materi.mimes' => 'Format file harus berupa PDF, DOC, DOCX, PPT, atau PPTX.',
            'file_materi.max' => 'Ukuran file maksimal adalah 10 MB.',
        ]);

        $file = $request->file('file_materi');
        $ekstensi = strtolower($file->getClientOriginalExtension());
        $namaFile = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ekstensi;
        $pathFile = $file->storeAs('materi', $namaFile, 'public');

        Materi::create([
            'judul_materi' => $validated['judul_materi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_materi' => $pathFile,
            'tipe_file' => $ekstensi,
            'tanggal_upload' => $validated['tanggal_upload'],
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'kategori_materi_id' => $validated['kategori_materi_id'],
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('materi.index')->with('success', 'Materi pembelajaran berhasil diunggah dan disimpan.');
    }

    public function show($id)
    {
        $materi = Materi::with(['mataPelajaran', 'kategoriMateri', 'user'])->findOrFail($id);
        return view('materi.show', compact('materi'));
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        $mapelList = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $kategoriList = KategoriMateri::orderBy('nama_kategori', 'asc')->get();

        return view('materi.edit', compact('materi', 'mapelList', 'kategoriList'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $validated = $request->validate([
            'judul_materi' => 'required|string|max:150',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'kategori_materi_id' => 'required|exists:kategori_materi,id',
            'tanggal_upload' => 'required|date',
            'deskripsi' => 'nullable|string',
            'file_materi' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
        ], [
            'file_materi.mimes' => 'Format file harus berupa PDF, DOC, DOCX, PPT, atau PPTX.',
            'file_materi.max' => 'Ukuran file maksimal adalah 10 MB.',
        ]);

        $pathFile = $materi->file_materi;
        $ekstensi = $materi->tipe_file;

        if ($request->hasFile('file_materi')) {
            if ($materi->file_materi && Storage::disk('public')->exists($materi->file_materi)) {
                Storage::disk('public')->delete($materi->file_materi);
            }

            $file = $request->file('file_materi');
            $ekstensi = strtolower($file->getClientOriginalExtension());
            $namaFile = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $ekstensi;
            $pathFile = $file->storeAs('materi', $namaFile, 'public');
        }

        $materi->update([
            'judul_materi' => $validated['judul_materi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_materi' => $pathFile,
            'tipe_file' => $ekstensi,
            'tanggal_upload' => $validated['tanggal_upload'],
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'kategori_materi_id' => $validated['kategori_materi_id'],
        ]);

        return redirect()->route('materi.index')->with('success', 'Data materi pembelajaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->file_materi && Storage::disk('public')->exists($materi->file_materi)) {
            Storage::disk('public')->delete($materi->file_materi);
        }

        $materi->delete();

        return redirect()->route('materi.index')->with('success', 'Materi pembelajaran beserta filenya berhasil dihapus.');
    }

    public function download($id)
    {
        $materi = Materi::findOrFail($id);

        if (!$materi->file_materi || !Storage::disk('public')->exists($materi->file_materi)) {
            return redirect()->route('materi.index')->with('error', 'File dokumen tidak ditemukan di server.');
        }

        $namaUnduhan = Str::slug($materi->judul_materi) . '.' . $materi->tipe_file;
        return Storage::disk('public')->download($materi->file_materi, $namaUnduhan);
    }

    public function cetakPdf(Request $request)
    {
        $query = Materi::with(['mataPelajaran', 'kategoriMateri', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul_materi', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        if ($request->filled('kategori_materi_id')) {
            $query->where('kategori_materi_id', $request->kategori_materi_id);
        }

        $materi = $query->latest('tanggal_upload')->get();
        $namaMapelFilter = $request->filled('mata_pelajaran_id')
            ? (MataPelajaran::find($request->mata_pelajaran_id)->nama_mapel ?? 'Semua Mata Pelajaran')
            : 'Semua Mata Pelajaran';
        $namaKategoriFilter = $request->filled('kategori_materi_id')
            ? (KategoriMateri::find($request->kategori_materi_id)->nama_kategori ?? 'Semua Kategori')
            : 'Semua Kategori';

        $pdf = Pdf::loadView('materi.pdf', compact('materi', 'namaMapelFilter', 'namaKategoriFilter'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Materi_Materlearn_' . date('Ymd_His') . '.pdf');
    }
}