<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = ['siswa_id', 'mapel_id', 'nilai'];

    // Relasi: Satu data nilai dimiliki satu siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Relasi: Satu data nilai dimiliki satu mapel
    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
}
