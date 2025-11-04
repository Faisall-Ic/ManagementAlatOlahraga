<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::latest()->paginate(10);
        return view('dashboard', compact('alat'));
    }



    public function create()
    {
        return view('alat.create');
    }


    public function store(Request $request) {

        $ValidateData = $request->validate([
            'nama_alat' => 'required',
            'status_alat' => 'required',
            'jumlah_alat' => 'required',
            'gambar_alat' => 'image|file|mimes:png,jpg,jpeg,gif,svg'
        ]);

        if ($request->hasFile('gambar_alat')) {
            $path = $request->file('gambar_alat')->store('gambar_alat', 'public');
            $ValidateData['gambar_alat'] = $path;
        }

        Alat::create($ValidateData);
        return redirect()->route('dashboard')->with('success', 'Alat Berhasil Ditambahkan!');
    }

    public function show($id)
    {
        $item = Alat::findOrFail($id);
        return view('alat.show', compact('alat'));
    }
    
    public function edit($id)
    {
        $item = Alat::findOrFail($id);
        return view('alat.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Alat::findOrFail($id);

        $validatedData = $request->validate([
            'nama_alat' => 'required',
            'status_alat' => 'required',
            'jumlah_alat' => 'required',
            'gambar_alat' => 'image|file|mimes:png,jpg,jpeg,gif,svg'
        ]);

        if ($request->hasFile('gambar_alat')) {
            $path = $request->file('gambar_alat')->store('gambar_alat', 'public');
            $validatedData['gambar_alat'] = $path;
        }

        $item->update($validatedData);
        return redirect()->route('dashboard')->with('success', 'Alat berhasil diupdate!');
    }

    public function destroy($id)
    {
        $item = Alat::findOrFail($id);
        $item->delete();
        return redirect()->route('dashboard')->with('success', 'Alat Berhasil Dihapus!');
    }
}
