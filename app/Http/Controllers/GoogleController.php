<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Socialite;
use Illuminate\Support\Str;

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

            $user = User::updateOrCreate(
                [
                    'google_id' => $googleUser->id,
                ],
                [
                    'full_name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'username' => $this->generateUniqueUsername($googleUser->email, $googleUser->id),
                    'avatar_url' => $googleUser->avatar,
                    'email_verified_at' => now(),
                    'last_login_at' => now(),
                    'status' => 'active',
                    // free_downloads_remaining default 3 sudah di migration
                    // earned_downloads default 0 sudah di migration
                ]
            );

            Auth::login($user);

            // Cek apakah user baru (baru dibuat)
            if ($user->wasRecentlyCreated) {
                return redirect('/')
                    ->with('success', 'Selamat datang di OpenBook! Anda mendapat 3 download gratis! 🎉');
            }

            return redirect('/')
                ->with('success', 'Selamat datang kembali, ' . $user->full_name . '!');
        } catch (\Exception $e) {
            Log::error('Google Login Error: ' . $e->getMessage());

            return redirect('login')
                ->with('error', 'Terjadi kesalahan saat login dengan Google. Silakan coba lagi.');
        }
    }

    /**
     * Generate username unik dari email atau google_id
     */
    private function generateUniqueUsername($email, $googleId)
    {
        // Ambil bagian sebelum @ dari email
        $baseUsername = explode('@', $email)[0];
        $baseUsername = Str::slug($baseUsername, '');
        $baseUsername = strtolower($baseUsername);

        // Cek apakah username sudah ada
        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        return $username;
    }

    /**
     * Logout user
     */
    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/')
            ->with('success', 'Anda berhasil logout.');
    }
}
