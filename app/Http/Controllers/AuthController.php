<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

            // Cap waktu sesi untuk rule auto-logout di luar jam kerja
            // (middleware CekJamKerja membandingkan login_at dengan window
            // 17:00–06:00 WIB — sesi malam dibatasi 60 menit).
            $request->session()->put('login_at', now()->toDateTimeString());

            // Popup notifikasi "login di luar jam kerja" (sekali tampil di
            // halaman berikutnya — di-pull oleh layouts/admin).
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

    /**
     * Halaman ubah password sendiri (diakses dari dropdown profil).
     */
    public function ubahPasswordForm()
    {
        return view('pages.pengaturan.ubah_password');
    }

    /**
     * Proses ubah password: cek password saat ini, hash ulang yang baru.
     */
    public function ubahPassword(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'password_current' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password_current.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if (!Hash::check($request->input('password_current'), $user->password)) {
            return back()->withErrors(['password_current' => 'Password saat ini salah.'])->withInput();
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        ActivityLog::catat('Ubah Password', 'User mengubah password sendiri.');

        return redirect()->route('dashboard')->with('success', 'Password berhasil diubah.');
    }
}
