<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentApplication extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'nama_lengkap',
        'email',
        'notelp',
        'jenis_kelamin',
        'asal_sekolah',
        'minat_jurusan',
        'nama_orang_tua',
        'orang_tua_telp',
        'orang_tua_email',
        'agama',
        'nik',
        'ttl',
        'umur',
        'nilai_ipa',
        'nilai_ips',
        'nilai_matematika',
        'nilai_binggris',
        'nilai_bindo',
        'status_pengumuman',
    ];
    public function getRataRataAttribute()
    {
        $nilai = collect([
            $this->nilai_ipa,
            $this->nilai_ips,
            $this->nilai_matematika,
            $this->nilai_binggris,
            $this->nilai_bindo,
        ])->filter();

        return $nilai->count() ? round($nilai->avg(), 2) : 0;
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
