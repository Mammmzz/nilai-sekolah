<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gurus = Guru::latest()->paginate(10);
        return view('admin.guru.index', compact('gurus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|unique:gurus,nip',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        try {
            DB::transaction(function () use ($validatedData) {
                // Create User
                $user = User::create([
                    'name' => $validatedData['nama'],
                    'email' => $validatedData['email'],
                    'password' => Hash::make($validatedData['password']),
                    'role' => 'guru',
                ]);

                // Create Guru
                Guru::create([
                    'user_id' => $user->id,
                    'nip' => $validatedData['nip'],
                    'nama' => $validatedData['nama'],
                    'jenis_kelamin' => $validatedData['jenis_kelamin'],
                    'alamat' => $validatedData['alamat'],
                    'no_hp' => $validatedData['no_hp'],
                ]);
            });

            return redirect()->route('admin.guru.index')->with('success', 'Data guru baru berhasil ditambahkan.');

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
    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guru $guru)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|unique:gurus,nip,' . $guru->id,
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|max:255|unique:users,email,' . $guru->user_id,
            'password' => 'nullable|string|min:8',
        ]);

        try {
            DB::transaction(function () use ($validatedData, $guru) {
                // Update User
                $user = $guru->user;
                $user->name = $validatedData['nama'];
                $user->email = $validatedData['email'];
                if (!empty($validatedData['password'])) {
                    $user->password = Hash::make($validatedData['password']);
                }
                $user->save();

                // Update Guru
                $guru->update([
                    'nip' => $validatedData['nip'],
                    'nama' => $validatedData['nama'],
                    'jenis_kelamin' => $validatedData['jenis_kelamin'],
                    'alamat' => $validatedData['alamat'],
                    'no_hp' => $validatedData['no_hp'],
                ]);
            });

            return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors('Terjadi kesalahan saat memperbarui data. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        try {
            // The user is deleted, and the guru record is deleted automatically via cascade
            $guru->user()->delete();
            return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('admin.guru.index')->withErrors('Gagal menghapus data guru.');
        }
    }
}
