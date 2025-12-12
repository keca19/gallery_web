<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;

class GaleriController extends Controller
{
    // =========================
    // TAMPILKAN LIST GALERI (ADMIN)
    // =========================
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');

        $query = Galeri::latest();

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        $data = $query->get();

        return view('galeri.index', compact('data', 'kategori'));
    }

    // =========================
    // FORM CREATE
    // =========================
    public function create()
    {
        return view('galeri.create');
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:4096'
        ]);

        $fileName = time() . '_' . $request->file('foto')->getClientOriginalName();
        $request->file('foto')->move(public_path('uploads/galeri'), $fileName);

        Galeri::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'foto' => $fileName
        ]);

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil ditambahkan!');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id)
    {
        $data = Galeri::findOrFail($id);
        return view('galeri.edit', compact('data'));
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:4096'
        ]);

        $data = Galeri::findOrFail($id);

        if ($request->hasFile('foto')) {
            $oldPath = public_path('uploads/galeri/' . $data->foto);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }

            $fileName = time() . '_' . $request->file('foto')->getClientOriginalName();
            $request->file('foto')->move(public_path('uploads/galeri'), $fileName);

            $data->foto = $fileName;
        }

        $data->judul = $request->judul;
        $data->kategori = $request->kategori;
        $data->save();

        return redirect()->route('galeri.index')->with('success', 'Data berhasil diperbarui!');
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($id)
    {
        $data = Galeri::findOrFail($id);

        $path = public_path('uploads/galeri/' . $data->foto);
        if (file_exists($path)) {
            @unlink($path);
        }

        $data->delete();

        return redirect()->route('galeri.index')->with('success', 'Foto berhasil dihapus.');
    }


    // =========================
    // HALAMAN GUEST GALERI + FILTER
    // =========================
    public function guestGallery(Request $request)
    {
        $kategori = $request->query('kategori');

        $query = Galeri::latest();

        if (!empty($kategori)) {
            $query->where('kategori', $kategori);
        }

        $data = $query->get();

        return view('guest.gallery', compact('data', 'kategori'));
    }
}
