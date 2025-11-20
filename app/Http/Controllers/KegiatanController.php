<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    //kegiatan admin
    public function kegiatan()
    {
        $kegiatan = Kegiatan::with(['siswa'])->orderBy('jam_mulai', 'desc')->get();
        return view('admin.kegiatan.kegiatan', compact('kegiatan'));
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $kegiatan = Kegiatan::where('id_siswa', Auth::user()->siswa->id)->orderBy('jam_mulai', 'desc')->get();
        return view('siswa.kegiatan.index', compact('kegiatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('siswa.kegiatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'kegiatan' => 'required|string',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'dokumentasi' => 'required|image|mimes:jpg,png,jpeg'
        ]);

        $gambar = $request->file('dokumentasi')->store('kegiatan', 'public');

        Kegiatan::create([
            'id_siswa' => Auth::user()->siswa->id,
            'kegiatan' => $request->kegiatan,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'dokumentasi' => $gambar
        ]);
        return redirect()->route('siswa.kegiatan.index')->with('success', 'Kegiatan berhasil ditambah.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kegiatan $kegiatan)
    {
        //
        return view('siswa.kegiatan.edit',  compact('kegiatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kegiatan $kegiatan)
    {
        //
        $request->validate([
            'kegiatan' => 'required|string',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'dokumentasi' => 'nullable|image|mimes:jpg,png,jpeg'
        ]);

        $data = [
            'kegiatan' => $request->kegiatan,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
        ];

        if ($request->hasFile('dokumentasi')) {
            if ($kegiatan->dokumentasi && Storage::disk('public')->exists($kegiatan->dokumentasi)) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }
            $data['dokumentasi'] = $request->file('dokumentasi')->store('kegiatan', 'public');
        }

        $kegiatan->update($data);
        return redirect()->route('siswa.kegiatan.index')->with('success', 'Kegiatan berhasil diupdate.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kegiatan $kegiatan)
    {
        //
        if ($kegiatan->dokumentasi) {
            Storage::disk('public')->delete($kegiatan->dokumentasi);
        }

        $kegiatan->delete();
        return redirect()->route('siswa.kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
