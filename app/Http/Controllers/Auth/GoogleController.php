<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        // Jangan gunakan stateless(): parameter "state" wajib aktif
        // untuk mencegah login CSRF pada alur OAuth.
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect('/login')->with('error', 'Login Google dibatalkan.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();

            // Tolak email Google yang belum terverifikasi (jika informasinya tersedia).
            if (($googleUser->user['email_verified'] ?? true) === false) {
                return redirect('/login')->with('error', 'Email Google belum terverifikasi.');
            }

            // 1. Utamakan pencocokan berdasarkan google_id (akun yang sudah terhubung).
            $user = User::where('google_id', $googleUser->getId())->first();

            if (! $user) {
                // 2. Fallback: cari berdasarkan email.
                // Tolak bila email ternyata dipakai lebih dari satu akun (data lama),
                // agar tidak ada pemilihan akun yang tidak deterministik.
                $emailMatches = User::where('email', $googleUser->getEmail())->limit(2)->get();

                if ($emailMatches->count() > 1) {
                    return redirect('/login')->with(
                        'error',
                        'Email ini terdaftar pada lebih dari satu akun. Hubungi admin untuk memperbaikinya.'
                    );
                }

                $user = $emailMatches->first();

                if ($user) {
                    // Akun manual (punya password) TIDAK boleh digabung otomatis.
                    if ($user->password !== null) {
                        return redirect('/login')->with(
                            'error',
                            'Email sudah terdaftar dengan password. Silakan login manual terlebih dahulu.'
                        );
                    }

                    // Email milik akun Google lain yang berbeda google_id.
                    if ($user->google_id !== null && $user->google_id !== $googleUser->getId()) {
                        return redirect('/login')->with(
                            'error',
                            'Email ini sudah terhubung dengan akun Google lain.'
                        );
                    }

                    // Akun Google lama yang belum menyimpan google_id: tautkan sekarang.
                    if ($user->google_id === null) {
                        $user->forceFill(['google_id' => $googleUser->getId()])->save();
                    }
                }
            }

            if ($user) {
                Auth::login($user);
                $request->session()->regenerate();

                return redirect('/siswa/dashboard');
            }

            // 3. User baru: simpan data Google ke session, lalu minta kode undangan.
            session([
                'google_user' => [
                    'google_id' => $googleUser->getId(),
                    'name'      => $googleUser->getName(),
                    'email'     => $googleUser->getEmail(),
                    'avatar'    => $googleUser->getAvatar(),
                ]
            ]);

            return redirect()->route('auth.kode-undangan');

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Login Google gagal. Silakan coba lagi.');
        }
    }
}
