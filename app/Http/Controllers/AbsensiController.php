<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Absen()
    {
        $absen = Absen::with(['siswa'])->orderBy('tanggal', 'desc')->get();
        return view('admin.absen.absen', compact('absen'));
    }

    public function index()
    {
        $absen = Absen::where('id_siswa', Auth::user()->siswa->id)->orderBy('tanggal', 'desc')->get();
        return view('siswa.absensi.index', compact('absen'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 🔹 Validasi input dari form
        $request->validate([
            'status' => 'required', // wajib isi status (hadir, izin, sakit, libur)
            'keterangan' => 'required_if:status,izin,sakit,libur' // wajib isi keterangan jika bukan hadir
        ]);

        // 🔹 Ambil tanggal hari ini (format: YYYY-MM-DD)
        $today = Carbon::today();

        // 🔹 Cek apakah siswa sudah absen hari ini
        if (Absen::where('id_siswa', Auth::user()->siswa->id)
            ->where('tanggal', $today)
            ->exists()
        ) {
            return back()->with('error', 'Siswa sudah absen hari ini');
        }

        // 🔹 Ambil absensi terakhir siswa
        $lastAbsensi = Absen::where('id_siswa', Auth::user()->siswa->id)->orderBy('tanggal', 'desc')->first();

        // 🔹 Jika ada absensi terakhir, hitung tanggal berikutnya
        if ($lastAbsensi) {
            $nextDate = Carbon::parse($lastAbsensi->tanggal)->addDay();

            // 🔹 Loop untuk menandai hari yang terlewat (tanpa absen) sebagai "alpa"
            // Selama tanggal berikutnya masih lebih kecil dari hari ini
            while ($nextDate->lt($today)) {

                // Cek jika hari tersebut bukan Sabtu (6) atau Minggu (0)
                if (!in_array($nextDate->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY])) {

                    // Buat absensi otomatis dengan status "alpa"
                    Absen::create([
                        'id_siswa' => Auth::user()->siswa->id,
                        'tanggal' => $nextDate->toDateString(),
                        'status' => 'alpa',
                        'keterangan' => 'Tidak Melakukan Absensi'
                    ]);
                }

                // Geser ke tanggal berikutnya
                $nextDate->addDay();
            }
        }

        // 🔹 Simpan data absensi hari ini
        Absen::create([
            'id_siswa' =>  Auth::user()->siswa->id,
            'tanggal' => $today,
            'jam_masuk' => $request->status == 'hadir' ? now()->format('H:i:s') : null,
            'status' => $request->status,
            'keterangan' => $request->status == 'hadir' ? null : $request->keterangan,
        ]);

        // 🔹 Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('succes', 'Absensi Masuk Berhasil');
    }
    public function pulang($id)
    {
        $absensi = Absen::findOrFail($id);

        // Cegah input ganda
        if ($absensi->jam_keluar) {
            return redirect()->back()->with('error', 'Jam pulang sudah dicatat.');
        }

        // Pastikan hanya siswa bersangkutan yang boleh update
        if ($absensi->id_siswa != Auth::user()->siswa->id) {
            return redirect()->back()->with('error', 'Anda tidak diizinkan mengubah absensi ini.');
        }

        // Isi jam_keluar
        $absensi->jam_keluar = now()->format('H:i:s');
        $absensi->save();

        return redirect()->back()->with('success', 'Jam pulang berhasil dicatat.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
