<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Nilai;

class DashboardController extends Controller
{
    public function index()
    {
        // Siswa hanya bisa melihat nilainya sendiri
        $user = Auth::user();
        $siswa = $user->siswa; // Ambil data siswa dari user yang login
        $nilais = Nilai::where('siswa_id', $siswa->id)->with(['mapel'])->get();
        return view('siswa.dashboard', compact('nilais', 'user'));
    }
}
