<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentApplication;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('siswa')->user();

        $app = StudentApplication::where('email', $user->email)->first();

        return view('siswa.dashboard', [
            'user' => $user,
            'app' => $app,
        ]);
    }
}
