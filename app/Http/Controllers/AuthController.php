<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //
    public function index()
    {
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $rules = [
            "username" => 'required',
            "password" => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'error' => true,
                'message' => 'Username and password are required'
            ], 200);
        } else {
            $credentials = request(['username', 'password']);
            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'error' => true,
                    'message' => 'Username or password invalid'
                ], 200);
            }
            $user = Auth::getProvider()->retrieveByCredentials($credentials);
            Auth::login($user, true);

            // Promo 22 Des 2026 — auto-logout di luar jam kerja:
            // login_at dipakai middleware CekJamKerja (window 17:00-06:00 WIB;
            // sesi malam dibatasi 60 menit). Notifikasi sekali di halaman
            // berikutnya di-pull oleh layouts/admin.
            $request->session()->put('login_at', now()->toDateTimeString());
            $__jk = config('jamkerja');
            if (!empty($__jk['aktif'])) {
                $__menit = now()->hour * 60 + now()->minute;
                $__toMin = fn ($s) => ((int) substr($s, 0, 2)) * 60 + ((int) substr($s, 3, 2));
                $__luar = $__menit >= $__toMin($__jk['logout_mulai']) || $__menit < $__toMin($__jk['logout_selesai']);
                if ($__luar) {
                    $request->session()->put('notif_luar_jam_kerja', [
                        'mulai' => $__jk['logout_mulai'],
                        'selesai' => $__jk['logout_selesai'],
                        'masa' => $__jk['masa_sesi'],
                    ]);
                }
            }

            ActivityLog::catat('Login', 'Login ke sistem dari IP ' . $request->ip());

            return response()->json([
                'error' => false,
                'message' => 'Success Login'
            ], 200);
        }
    }

    public function logout(Request $request)
    {
        ActivityLog::catat('Logout', 'Logout dari sistem');

        Auth::logout();
        return redirect()->route("login");
    }
}
