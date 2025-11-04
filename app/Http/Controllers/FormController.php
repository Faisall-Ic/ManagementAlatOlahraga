<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
    {
        $form = Form::latest()->paginate(10);
        return view('form.index', compact('form'));
    }



    public function create()
    {
        return view('form.create');
    }


    public function store(Request $request) {

        $ValidateData = $request->validate([
            'nama_pinjam' => 'required',
            'nama_alat' => 'required',
            'jumlah_alat' => 'required',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'required',
        ]);

        Form::create($ValidateData);
        return redirect()->route('welcome')->with('success', 'Peminjamin Berhasil!');
    }

    public function show($id)
    {
        $item = Form::findOrFail($id);
        return view('form.show', compact('form'));
    }
    
    public function edit($id)
    {
        $item = Form::findOrFail($id);
        return view('form.edit', compact('item'));
    }

    public function approve(string $id)
    {
        $form = Form::findOrFail($id);
        $form->update(['status_alat' => 'approved']);

        return redirect()->route('form.index')->with('success', 'Data berhasil disetujui.');
    }
    public function destroy($id)
    {
        $form = Form::findOrFail($id);
        $form->delete();

        return redirect()->route('form.index')->with('success', 'Data berhasil dihapus.');
    }
}
