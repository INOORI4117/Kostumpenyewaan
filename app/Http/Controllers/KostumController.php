<?php

namespace App\Http\Controllers;

use App\Models\Kostum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KostumController extends Controller
{
    public function index()
    {
        $kostums = Kostum::paginate(10);
        return view('kostums.index', compact('kostums'));
    }

    public function create()
    {
        return view('kostums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kostum'     => 'required|string|max:100',
            'kategori_kostum' => 'required|string|max:50',
            'ukuran'          => 'required|in:S,M,L,XL,XXL',
            'harga_sewa'      => 'required|numeric|min:0',
            'stok'            => 'required|integer|min:1',
            'kondisi'         => 'required|string|max:20',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('public/kostums');
            $data['foto'] = basename($path);
        }

        Kostum::create($data);

        return redirect()->route('kostums.index')
                         ->with('success', 'Kostum berhasil ditambahkan!');
    }

    public function show(Kostum $kostum)
    {
        return view('kostums.show', compact('kostum'));
    }

    public function edit(Kostum $kostum)
    {
        return view('kostums.edit', compact('kostum'));
    }

    public function update(Request $request, Kostum $kostum)
    {
        $request->validate([
            'nama_kostum'     => 'required|string|max:100',
            'kategori_kostum' => 'required|string|max:50',
            'ukuran'          => 'required|in:S,M,L,XL,XXL',
            'harga_sewa'      => 'required|numeric|min:0',
            'stok'            => 'required|integer|min:1',
            'kondisi'         => 'required|string|max:20',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            // Hapus foto lama kalau ada
            if ($kostum->foto) {
                Storage::delete('public/kostums/' . $kostum->foto);
            }

            $path = $request->file('foto')->store('public/kostums');
            $data['foto'] = basename($path);
        }

        $kostum->update($data);

        return redirect()->route('kostums.index')
                         ->with('success', 'Kostum berhasil diperbarui!');
    }

    public function destroy(Kostum $kostum)
    {
        if ($kostum->foto) {
            Storage::delete('public/kostums/' . $kostum->foto);
        }

        $kostum->delete();

        return redirect()->route('kostums.index')
                         ->with('success', 'Kostum berhasil dihapus!');
    }
}