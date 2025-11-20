<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Absen;
use App\Models\Dudi;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $siswa = Siswa::with(['user', 'pembimbing', 'kelas', 'dudi'])->get();
        return view('admin.users.siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $kelas = Kelas::all();
        $dudi = Dudi::all();
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.users.siswa.create', compact([
            'kelas',
            'dudi',
            'pembimbing'
        ]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'nama_kelas' => 'required',
            'nama_dudi' => 'required',
            'nis' => 'required|unique:siswas,nis',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'alamat' => 'required',
            'pembimbing' => 'required'
        ]);
        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => 'siswa'
            ]);

            Siswa::create([
                'id_user' => $user->id,
                'id_kelas' => $request->nama_kelas,
                'id_dudi' => $request->nama_dudi,
                'nis' => $request->nis,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'id_pembimbing' => $request->pembimbing
            ]);
            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Data Siswa Berhasil ditambah');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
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
    public function edit(Siswa $siswa)
    {
        //
        $kelas = Kelas::all();
        $dudi = Dudi::all();
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.users.siswa.edit', compact('siswa', 'kelas', 'dudi', 'pembimbing'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        //
        $user = User::findOrfail($siswa->id_user);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
            'nama_kelas' => 'required',
            'nama_dudi' => 'required',
            'nis' => 'required|unique:siswas,nis,' . $siswa->id,
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'alamat' => 'required',
            'pembimbing' => 'required'
        ]);


        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $user->password
        ]);

        $siswa->update([
            'id_kelas' => $request->nama_kelas,
            'id_dudi' => $request->nama_dudi,
            'nis' => $request->nis,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'id_pembimbing' => $request->pembimbing
        ]);
        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        //
        $user = User::find($siswa->id_user);
        $kegiatans = Kegiatan::where('id_siswa', $siswa->id)->get();
        foreach ($kegiatans as $kegiatan) {
            if ($kegiatan->dokumentasi) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }
        }
        if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }

        $user->delete();
        $siswa->delete();
        return redirect()->back()->with('success', 'Data siswa berhasil dihapus.');
    }


    //profile
    public function ProfileSiswa()
    {
        $siswa = Siswa::where('id_user', Auth::user()->id)->first();
        return view('siswa.profile.index', compact('siswa'));
    }

    public function ProfileUpdate(Request $request)
    {
        $user = Auth::user();
        $siswa = $user->siswa;

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',

            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg',
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $dataUser = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $user->password,
        ];

        $dataSiswa = [
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
        ];

        if ($request->hasFile('foto')) {
            if ($siswa->foto && Storage::disk('public')->exists('' . $siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $dataSiswa['foto'] = $request->file('foto')->store('profile', 'public');
        }

        $user->update($dataUser);
        $siswa->update($dataSiswa);
        return redirect()->route('siswa.profile')->with('success', 'profile berhasil diupdate.');
    }


    //absensi
    public function siswaAbsensi($id)
    {
        $siswaId = Siswa::where('id', $id)->where('id_pembimbing', Auth::user()->id)->first();

        if (!$siswaId) {
            abort('403', 'anda tidak memiliki akses untuk melihat absensi siswa ini');
        }

        $siswa = Siswa::findOrFail($id);
        $absen = Absen::where('id_siswa', $id)->get();
        return view('pembimbing.siswa.absensi', compact('absen', 'siswa'));
    }

    //kegiatan dan catatan
    public function siswa()
    {
        $siswa = Siswa::where('id_pembimbing', Auth::id())->get();
        return view('pembimbing.siswa.index', compact('siswa'));
    }

    public function kegiatan($id)
    {
        $siswaId = Siswa::where('id', $id)->where('id_pembimbing', Auth::user()->id)->first();

        if (!$siswaId) {
            abort('403', 'anda tidak memiliki akses untuk melihat kegiatan siswa ini');
        }

        $siswa = Siswa::with('user')->findOrFail($id);
        $kegiatan = Kegiatan::where('id_siswa', $id)->get();

        return view('pembimbing.siswa.kegiatan', compact('siswa', 'kegiatan'));
    }


    public function updateCatatan(Request $request, $id)
    {
        $request->validate([
            'catatan_pembimbing' => 'required|string',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->catatan_pembimbing = $request->catatan_pembimbing;
        $kegiatan->save();

        return back()->with('success', 'Catatan pembimbing berhasil diperbarui.');
    }
}
