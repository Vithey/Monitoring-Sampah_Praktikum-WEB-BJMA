<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    //Mengambil laporan Milik user yang blogin berdasarkan NIK DI SESSION
    public function history()
    {
        $riwayat = Laporan::where('nik_pelapor', session('user_nik'))
                            ->orderBy('created_at','desc')
                            ->get();
        return view('riwayat_laporan', compact('riwayat'));                                                                    
    }
    
// Menampilkan halaman form lapor
    public function index()
    {
        return view('lapor_sampah');
    }

    public function wp()
    {
        $laporan = Laporan::all();

        if ($laporan->isEmpty()) {
            return redirect()->back()->with('error', 'Data laporan masih kosong.');
        }

        // 1. Tentukan Bobot Kriteria (C1-C5)
        // C1:Volume, C2:Bau, C3:Jenis, C4:Lokasi, C5:Lama
        $w = [0.30, 0.15, 0.15, 0.20, 0.20];

        // 2. Perbaikan Bobot (Normalisasi Bobot agar total = 1)
        $total_w = array_sum($w);
        $wn = array_map(fn($val) => $val / $total_w, $w);

        $hasil_wp = [];

        foreach ($laporan as $l) {

            // 3. Hitung Vektor S (Pemangkatan Nilai Kriteria dengan Bobot)
            // Karena semua kriteria bersifat "Benefit", pangkat bernilai positif (+)
            $s = pow($l->c1, $wn[0]) * pow($l->c2, $wn[1]) * pow($l->c3, $wn[2]) * pow($l->c4, $wn[3]) * pow($l->c5, $wn[4]);

            $hasil_wp[] = [
                'id' => $l->id,
                'nik' => $l->nik_pelapor,
                'vektor_s' => $s
            ];
        }

        // 4. Hitung Vektor V (Nilai Preferensi)
        $total_s = array_sum(array_column($hasil_wp, 'vektor_s'));

        foreach ($hasil_wp as &$h) {
            $h['vektor_v'] = $h['vektor_s'] / $total_s;
        }

        // 5. Ranking berdasarkan Vektor V terbesar (DESC)
        $hasil_wp = collect($hasil_wp)->sortByDesc('vektor_v')->values()->all();

        return view('admin.wp', compact('hasil_wp', 'laporan'));
    }


    // Menyimpan data laporan
    public function store(Request $request)
    {
        // 1. Validasi Input yang ketat
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'koordinat' => 'required|string',
            'c1' => 'required|integer|between:1,5',
            'c2' => 'required|integer|between:1,5',
            'c3' => 'required|integer|between:1,5',
            'c4' => 'required|integer|between:1,5',
            'c5' => 'required|integer|between:1,5',
        ]);

        try {
            DB::beginTransaction();

            // 2. Proses Upload Foto
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');

                // Membuat nama file unik
                $filename = time() . '_' .
                    $request->session()->get('user_nik') . '.' .
                    $file->getClientOriginalExtension();

                // Simpan ke folder storage/app/public/sampah
                $file->storeAs('public/sampah', $filename);
            }

            // 3. Simpan data ke Database
            Laporan::create([
                'nik_pelapor' => session('user_nik'),
                'foto' => $filename,
                'koordinat' => $request->koordinat,
                'c1' => $request->c1,
                'c2' => $request->c2,
                'c3' => $request->c3,
                'c4' => $request->c4,
                'c5' => $request->c5,
                'status' => 'pending'
            ]);

            DB::commit();

            return redirect()->route('lapor.index')
                ->with('success', 'Laporan Anda berhasil dikirim dan akan segera diproses.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Hapus foto jika database gagal menyimpan
            if (isset($filename)) {
                Storage::delete('public/sampah/' . $filename);
            }

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
