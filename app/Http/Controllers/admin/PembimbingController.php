<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PembimbingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.users.pembimbing.index', compact('pembimbing'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.users.pembimbing.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' =>'pembimbing'
        ]);

        return redirect()->route('admin.pembimbing.index')->with('success', 'Data pembimbing berhasil ditambahkan.');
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
    public function edit(User $pembimbing)
    {
        //
        return view('admin.users.pembimbing.edit', compact('pembimbing'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $pembimbing)
    {
        //
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $pembimbing->id,
            'password' => 'nullable|min:8'
        ]);

        if($request->filled('password')){
            $pembimbing->password = Hash::make($request->password);
        }

        $pembimbing->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $pembimbing->password
        ]);
        return redirect()->route('admin.pembimbing.index')->with('success', 'Data pembimbing berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $pembimbing)
    {
        //
        if ($pembimbing->pembimbingSiswa()->count() > 0){
            return redirect()->route('admin.pembimbing.index')->with('error', 'Kelas ini tidak bisa dihapus karena masih memiliki siswa');
        }

        $pembimbing->delete();
        return redirect()->route('admin.pembimbing.index')->with('success', 'Data pembimbing berhasil dihapus.');
    }
}
