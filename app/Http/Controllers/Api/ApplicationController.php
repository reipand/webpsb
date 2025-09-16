<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StudentApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    // Public submit (boleh tanpa login, bisa juga kamu ubah jadi protected)
    public function store(Request $r)
    {
        $data = $r->validate([
            'nis'             => ['required', 'digits_between:5,20'],
            'nama_lengkap'    => ['required', 'string', 'max:150'],
            'email'           => ['required', 'email', 'max:150'],
            'notelp'          => ['required', 'string', 'min:9', 'max:30'],
            'jenis_kelamin'   => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'asal_sekolah'    => ['required', 'string', 'max:150'],
            'minat_jurusan'   => ['required', 'string', 'max:100'],
            'nama_orang_tua'  => ['required', 'string', 'max:150'],
            'orang_tua_telp'  => ['required', 'string', 'min:9', 'max:30'],
            'orang_tua_email' => ['required', 'email', 'max:150'],

            // 🔥 tambahan
            'agama'           => ['required', 'string', 'max:50'],
            'nik'             => ['required', 'digits:16'], // wajib 16 digit
            'ttl'             => ['required', 'string', 'max:150'],
            'umur'            => ['required', 'integer', 'min:5', 'max:30'],

            'nilai_ipa'       => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_ips'       => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_matematika' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_binggris'  => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_bindo'     => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $data['user_id'] = $r->user()->id;

        $app = StudentApplication::create($data);

        return response()->json(['message' => 'Pendaftaran tersimpan', 'data' => $app], 201);
    }



    // Admin-only (auth:sanctum)
    public function index(Request $r)
    {
        $q = StudentApplication::query()
            ->when($r->search, function ($qq) use ($r) {
                $s = '%' . $r->search . '%';
                $qq->where(function ($w) use ($s) {
                    $w->where('nama_lengkap', 'like', $s)
                        ->orWhere('nis', 'like', $s)
                        ->orWhere('minat_jurusan', 'like', $s)
                        ->orWhere('asal_sekolah', 'like', $s);
                });
            })
            ->orderByDesc('id');

        return $q->paginate(20);
    }

    public function show(StudentApplication $application)
    {
        return $application;
    }

    public function leaderboard()
    {
        $apps = StudentApplication::select(
            'id',
            'nama_lengkap',
            'nilai_ipa',
            'nilai_ips',
            'nilai_matematika',
            'nilai_binggris',
            'nilai_bindo'
        )
            ->get()
            ->map(function ($a) {
                $a->rata_rata = round((
                    $a->nilai_ipa +
                    $a->nilai_ips +
                    $a->nilai_matematika +
                    $a->nilai_binggris +
                    $a->nilai_bindo
                ) / 5, 2);
                return $a;
            })
            ->sortByDesc('rata_rata')
            ->values()
            ->take(10); // 🔥 ambil Top 10

        return response()->json($apps);
    }


    public function myPengumuman(Request $r)
    {
        $user = $r->user();

        $app = $user->application;

        if (!$app) {
            return response()->json([
                'message' => 'Data pendaftaran tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'nama_lengkap' => $app->nama_lengkap,
            'nis' => $app->nis,
            'status_pengumuman' => $app->status_pengumuman,
        ]);
    }
}
