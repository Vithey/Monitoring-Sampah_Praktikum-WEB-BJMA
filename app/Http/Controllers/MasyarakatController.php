
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasyarakatController;

class MasyarakatController extends Controller
{
    // ==========================================
    // 1. MENAMPILKAN HALAMAN REGISTRASI
    // ==========================================
    public function index()
    {
        return view('registrasi');
    }

    // ==========================================
    // 2. MENYIMPAN DATA REGISTRASI
    // ==========================================
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nik' => 'required|numeric|digits:16|unique:masyarakats,nik',
            'nama' => 'required|string|max:255',
            'telp' => 'required|numeric|digits_between:10,15',
            'email' => 'required|email|unique:masyarakats,email',
            'alamat' => 'required|string',
        ], [
            'nik.unique' => 'NIK ini sudah terdaftar!',
            'nik.digits' => 'NIK harus berjumlah 16 digit.',
            'email.unique' => 'Email sudah digunakan.',
            'required' => ':attribute wajib diisi.',
        ]);

        // Simpan ke database
        Masyarakat::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'telp' => $request->telp,
            'email' => $request->email,
            'alamat' => $request->alamat,
        ]);

        // Redirect dengan pesan sukses
        return redirect()->back()->with(
            'success',
            'Selamat! Registrasi Anda berhasil dilakukan.'
        );
    }

    // ==========================================
    // 3. MENAMPILKAN HALAMAN LOGIN
    // ==========================================
    public function showLogin()
    {
        return view('login');
    }

    // ==========================================
    // 4. PROSES LOGIN MASYARAKAT
    // ==========================================
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'nik' => 'required|numeric',
            'email' => 'required|email'
        ]);

        // Cek NIK dan Email di database
        $user = Masyarakat::where('nik', $request->nik)
            ->where('email', $request->email)
            ->first();

        if ($user) {

            // Simpan data ke session
            session([
                'login_masyarakat' => true,
                'user_id' => $user->id,
                'user_nik' => $user->nik,
                'user_nama' => $user->nama
            ]);

            return redirect()->route('lapor.index')
                ->with('success', 'Selamat Datang, ' . $user->nama);
        }

        // Jika login gagal
        return redirect()->back()
            ->with('error', 'NIK atau Email tidak ditemukan dalam sistem kami.');
    }

    // ==========================================
    // 5. PROSES LOGOUT
    // ==========================================
    public function logout()
    {
        session()->forget([
            'login_masyarakat',
            'user_id',
            'user_nik',
            'user_nama'
        ]);

        return redirect()->route('login')
            ->with('success', 'Anda telah keluar.');
    }
}
