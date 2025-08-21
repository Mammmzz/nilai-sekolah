<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\User;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $nilaiData = Nilai::with(['siswa.user', 'mapel.guru'])
                         ->orderBy('created_at', 'desc')
                         ->paginate(15);
        
        return view('admin.nilai.index', compact('nilaiData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswaList = Siswa::with('user')->get();
        $mapelList = Mapel::with('guru')->get();
        
        return view('admin.nilai.create', compact('siswaList', 'mapelList'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mapel,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ], [
            'siswa_id.required' => 'Siswa harus dipilih.',
            'mapel_id.required' => 'Mata pelajaran harus dipilih.',
            'nilai.required' => 'Nilai harus diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai minimal 0.',
            'nilai.max' => 'Nilai maksimal 100.',
        ]);
        
        // Check if grade already exists for this student and subject
        $existingNilai = Nilai::where('siswa_id', $request->siswa_id)
                             ->where('mapel_id', $request->mapel_id)
                             ->first();
        
        if ($existingNilai) {
            return redirect()->back()
                           ->withErrors(['siswa_id' => 'Nilai untuk siswa ini pada mata pelajaran ini sudah ada!'])
                           ->withInput();
        }
        
        try {
            Nilai::create([
                'siswa_id' => $request->siswa_id,
                'mapel_id' => $request->mapel_id,
                'nilai' => $request->nilai,
            ]);
            
            return redirect()->route('admin.nilai.index')
                           ->with('success', 'Data nilai berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withErrors('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.')
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Nilai $nilai)
    {
        $nilai->load(['siswa.user', 'mapel.guru']);
        return view('admin.nilai.show', compact('nilai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nilai $nilai)
    {
        $nilai->load(['siswa.user', 'mapel.guru']);
        $siswaList = Siswa::with('user')->get();
        $mapelList = Mapel::with('guru')->get();
        
        return view('admin.nilai.edit', compact('nilai', 'siswaList', 'mapelList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mapel,id',
            'nilai' => 'required|numeric|min:0|max:100',
        ], [
            'siswa_id.required' => 'Siswa harus dipilih.',
            'mapel_id.required' => 'Mata pelajaran harus dipilih.',
            'nilai.required' => 'Nilai harus diisi.',
            'nilai.numeric' => 'Nilai harus berupa angka.',
            'nilai.min' => 'Nilai minimal 0.',
            'nilai.max' => 'Nilai maksimal 100.',
        ]);
        
        // Check if grade already exists for this student and subject (excluding current record)
        $existingNilai = Nilai::where('siswa_id', $request->siswa_id)
                             ->where('mapel_id', $request->mapel_id)
                             ->where('id', '!=', $nilai->id)
                             ->first();
        
        if ($existingNilai) {
            return redirect()->back()
                           ->withErrors(['siswa_id' => 'Nilai untuk siswa ini pada mata pelajaran ini sudah ada!'])
                           ->withInput();
        }
        
        try {
            $nilai->update([
                'siswa_id' => $request->siswa_id,
                'mapel_id' => $request->mapel_id,
                'nilai' => $request->nilai,
            ]);
            
            return redirect()->route('admin.nilai.index')
                           ->with('success', 'Data nilai berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withErrors('Terjadi kesalahan saat memperbarui data. Silakan coba lagi.')
                           ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nilai $nilai)
    {
        try {
            $nilai->delete();
            return redirect()->route('admin.nilai.index')
                           ->with('success', 'Data nilai berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.nilai.index')
                           ->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }
}
