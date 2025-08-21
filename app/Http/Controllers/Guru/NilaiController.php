<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Mapel;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guru = Auth::user();
        $mapels = $guru->mapel; // Get subjects taught by current teacher
        
        // Get all grades for subjects taught by current teacher
        $nilaiData = Nilai::with(['siswa.user', 'mapel'])
                         ->whereHas('mapel', function($query) use ($guru) {
                             $query->where('guru_id', $guru->id);
                         })
                         ->paginate(15);
        
        return view('guru.nilai.index', compact('nilaiData', 'mapels'));
    }

    /**
     * Display grades for a specific subject
     */
    public function byMapel($mapel_id)
    {
        $guru = Auth::user();
        
        // Verify that this subject belongs to the current teacher
        $mapel = Mapel::where('id', $mapel_id)
                     ->where('guru_id', $guru->id)
                     ->firstOrFail();
        
        $nilaiData = Nilai::with(['siswa.user'])
                         ->where('mapel_id', $mapel_id)
                         ->paginate(15);
        
        $siswaWithoutGrades = Siswa::with('user')
                                  ->whereNotIn('id', function($query) use ($mapel_id) {
                                      $query->select('siswa_id')
                                            ->from('nilai')
                                            ->where('mapel_id', $mapel_id);
                                  })
                                  ->get();
        
        return view('guru.nilai.by-mapel', compact('nilaiData', 'mapel', 'siswaWithoutGrades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $guru = Auth::user();
        $mapels = $guru->mapel;
        $siswaList = Siswa::with('user')->get();
        
        return view('guru.nilai.create', compact('mapels', 'siswaList'));
    }

    /**
     * Show form for creating grade for specific subject
     */
    public function createByMapel($mapel_id)
    {
        $guru = Auth::user();
        
        // Verify that this subject belongs to the current teacher
        $mapel = Mapel::where('id', $mapel_id)
                     ->where('guru_id', $guru->id)
                     ->firstOrFail();
        
        // Get students who don't have grades for this subject yet
        $siswaList = Siswa::with('user')
                         ->whereNotIn('id', function($query) use ($mapel_id) {
                             $query->select('siswa_id')
                                   ->from('nilai')
                                   ->where('mapel_id', $mapel_id);
                         })
                         ->get();
        
        return view('guru.nilai.create', compact('mapel', 'siswaList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|exists:mapel,id',
            'siswa_id' => 'required|exists:siswa,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);
        
        $guru = Auth::user();
        
        // Verify that this subject belongs to the current teacher
        $mapel = Mapel::where('id', $request->mapel_id)
                     ->where('guru_id', $guru->id)
                     ->firstOrFail();
        
        // Check if grade already exists for this student and subject
        $existingNilai = Nilai::where('siswa_id', $request->siswa_id)
                             ->where('mapel_id', $request->mapel_id)
                             ->first();
        
        if ($existingNilai) {
            return redirect()->back()
                           ->withErrors(['siswa_id' => 'Nilai untuk siswa ini pada mata pelajaran ini sudah ada!'])
                           ->withInput();
        }
        
        Nilai::create([
            'siswa_id' => $request->siswa_id,
            'mapel_id' => $request->mapel_id,
            'nilai' => $request->nilai,
        ]);
        
        return redirect()->route('guru.nilai.by-mapel', $request->mapel_id)
                        ->with('success', 'Nilai berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $guru = Auth::user();
        
        $nilai = Nilai::with(['siswa.user', 'mapel'])
                     ->whereHas('mapel', function($query) use ($guru) {
                         $query->where('guru_id', $guru->id);
                     })
                     ->findOrFail($id);
        
        return view('guru.nilai.show', compact('nilai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $guru = Auth::user();
        
        $nilai = Nilai::with(['siswa.user', 'mapel'])
                     ->whereHas('mapel', function($query) use ($guru) {
                         $query->where('guru_id', $guru->id);
                     })
                     ->findOrFail($id);
        
        return view('guru.nilai.edit', compact('nilai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
        ]);
        
        $guru = Auth::user();
        
        $nilai = Nilai::whereHas('mapel', function($query) use ($guru) {
                      $query->where('guru_id', $guru->id);
                  })
                  ->findOrFail($id);
        
        $nilai->update([
            'nilai' => $request->nilai,
        ]);
        
        return redirect()->route('guru.nilai.by-mapel', $nilai->mapel_id)
                        ->with('success', 'Nilai berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $guru = Auth::user();
        
        $nilai = Nilai::whereHas('mapel', function($query) use ($guru) {
                      $query->where('guru_id', $guru->id);
                  })
                  ->findOrFail($id);
        
        $mapel_id = $nilai->mapel_id;
        $nilai->delete();
        
        return redirect()->route('guru.nilai.by-mapel', $mapel_id)
                        ->with('success', 'Nilai berhasil dihapus!');
    }
}
