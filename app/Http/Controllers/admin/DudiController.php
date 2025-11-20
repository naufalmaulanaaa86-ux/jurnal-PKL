<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Dudi;
use Illuminate\Http\Request;

class DudiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dudi = Dudi::orderBy('nama_dudi', 'desc')->get();
        return view('admin.dudi.index', compact('dudi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.dudi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dudi' => 'required|unique:dudis,nama_dudi',
            'bidang_usaha' => 'required',
            'alamat' => 'required',
            'direktur' => 'required',
            'pembimbing_dudi' => 'required',
            'kontak' => 'required'
        ]);

        Dudi::create($validated);
        return redirect()->route('admin.dudi.index')->with('success', 'Data DUDI berhasil ditambahkan.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dudi $dudi)
    {
        //
        return view('admin.dudi.edit', compact('dudi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dudi $dudi)
    {
        //
        $request->validate([
            'nama_dudi' => 'required|unique:dudis,nama_dudi,' . $dudi->id,
            'bidang_usaha' => 'required',
            'alamat' => 'required',
            'direktur' => 'required',
            'pembimbing_dudi' => 'required',
            'kontak' => 'required'
        ]);

        $dudi->update([
            'nama_dudi' => $request->nama_dudi,
            'bidang_usaha' => $request->bidang_usaha,
            'alamat' => $request->alamat,
            'direktur' => $request->direktur,
            'pembimbing_dudi' => $request->pembimbing_dudi,
            'kontak' => $request->kontak
        ]);
        return redirect()->route('admin.dudi.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dudi $dudi)
    {
        if ($dudi->siswa()->count() > 0){
            return redirect()->route('admin.dudi.index')->with('error', 'Dudi ini tidak bisa dihapus karena masih memiliki siswa');
        }

        $dudi->delete();
        return redirect()->route('admin.dudi.index')->with('success', 'Dudi berhasil dihapus.');
    }
}
