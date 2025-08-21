@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard Siswa</h2>
    <p>Selamat datang, <strong>{{ $user->name }}</strong>!</p>
    
    <h4>Daftar Nilai Anda:</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Guru</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($nilais as $key => $nilai)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $nilai->mapel->nama_mapel }}</td>
                    <td>{{ $nilai->mapel->guru->name }}</td>
                    <td>{{ $nilai->nilai }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data nilai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
