<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentApplication;
use App\Models\User;

class StudentApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = User::where('email', 'siswa@example.com')->first();

        if ($siswa) {
            StudentApplication::updateOrCreate(
                ['user_id' => $siswa->id],
                [
                    'nis'              => '123456',
                    'nama_lengkap'     => 'Siswa Demo',
                    'email'            => $siswa->email,
                    'notelp'           => '081234567890',
                    'jenis_kelamin'    => 'Laki-laki',
                    'asal_sekolah'     => 'SMA Negeri 1',
                    'minat_jurusan'    => 'RPL',
                    'nama_orang_tua'   => 'Bapak Demo',
                    'orang_tua_telp'   => '081298765432',
                    'orang_tua_email'  => 'ortu@example.com',

                    // 🔹 Tambahan field baru
                    'agama'            => 'Islam',
                    'nik'              => '1234567890123456',
                    'ttl'              => 'Jakarta, 01-01-2007',
                    'umur'             => 17,
                    'nilai_ipa'        => 85,
                    'nilai_ips'        => 78,
                    'nilai_matematika' => 90,
                    'nilai_binggris'   => 88,
                    'nilai_bindo'      => 92,

                    'status_pengumuman' => 'pending',
                ]
            );
        }
    }
}
