<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data total siswa, guru, dll untuk ditampilkan di dashboard
        $totalSiswa = Siswa::count();
        $totalGuru = User::where('role', 'guru')->count();
        return view('admin.dashboard', compact('totalSiswa', 'totalGuru'));
    }
}
