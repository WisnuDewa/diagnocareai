<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cari user berdasarkan google_id
            $user = User::where('google_id', $googleUser->id)->first();

            if (!$user) {
                // Jika belum ada, cek email yang sama
                $user = User::where('email', $googleUser->email)->first();

                if ($user) {
                    // Update user lama dengan google_id
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar,
                        'email_verified_at' => now(),
                    ]);
                } else {
                    // Buat user baru
                    $user = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar,
                        'email_verified_at' => now(),
                        'password' => bcrypt(Str::random(16)), // password acak
                    ]);
                }
            }

            Auth::login($user);

            // Pastikan session login berhasil
            if (Auth::check()) {
                return redirect()->route('home');
            } else {
                return redirect()->route('home')->with('error', 'Login gagal. Silakan coba lagi.');
            }
        } catch (Exception $e) {
            return redirect()->route('home')->with('error', 'Login dengan Google gagal: ' . $e->getMessage());
        }
    }
}