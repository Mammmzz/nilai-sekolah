<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mapels = Mapel::with('guru')->latest()->paginate(10);
        return view('admin.mapel.index', compact('mapels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gurus = User::where('role', 'guru')->get();
        return view('admin.mapel.create', compact('gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'guru_id' => 'required|exists:users,id',
        ]);

        try {
            Mapel::create($validatedData);
            return redirect()->route('admin.mapel.index')->with('success', 'Data mata pelajaran baru berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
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
    public function edit(Mapel $mapel)
    {
        $gurus = User::where('role', 'guru')->get();
        return view('admin.mapel.edit', compact('mapel', 'gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mapel $mapel)
    {
        $validatedData = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'guru_id' => 'required|exists:users,id',
        ]);

        try {
            $mapel->update($validatedData);
            return redirect()->route('admin.mapel.index')->with('success', 'Data mata pelajaran berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors('Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mapel $mapel)
    {
        try {
            $mapel->delete();
            return redirect()->route('admin.mapel.index')->with('success', 'Data mata pelajaran berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.mapel.index')->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
        }
    }
}
