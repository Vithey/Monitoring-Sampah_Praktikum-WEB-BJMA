<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $laporan = Laporan::orderBy('created_at','desc')->get();
        return view('admin.dashboard', compact('laporan'));
    }

    public function peta()
    {
        $laporan = Laporan::all(); // mengambil semua data laporan
        return view('admin.peta', compact('laporan'));
    }

    public function vikor()
    {
        $laporan = Laporan::all();
        if ($laporan->isEmpty()){
            return redirect()->back()->with('error','Data laporan masih kosong.');
        }
    }
}
