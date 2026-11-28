<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SocialLoginController extends Controller
{
    /**
     * Redirect ke halaman autentikasi Google.
     */
    public function redirectToGoogle(Request $request)
    {
        if ($request->filled('from')) {
            session(['social_auth_from' => $request->query('from')]);
        }
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback dari Google OAuth.
     */
    public function handleGoogleCallback()
    {
        $redirectRoute = session('social_auth_from') === 'signup' ? 'signup' : 'signin';

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            Log::error('Google OAuth Callback Error: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            $message = 'Gagal autentikasi dengan Google.';

            if (str_contains($e->getMessage(), 'cURL error 60') || str_contains($e->getMessage(), 'SSL certificate')) {
                $message .= ' Masalah sertifikat SSL cURL lokal. Pastikan curl.cainfo terkonfigurasi di PHP.';
            } elseif (str_contains($e->getMessage(), 'redirect_uri_mismatch')) {
                $message .= ' Redirect URI di .env tidak sama dengan yang didaftarkan di Google Cloud Console.';
            } elseif (str_contains($e->getMessage(), 'invalid_client')) {
                $message .= ' Client ID atau Secret Google tidak valid di file .env.';
            } else {
                $message .= ' (' . $e->getMessage() . ')';
            }

            return redirect()->route($redirectRoute)->withErrors(['social_login' => $message]);
        }

        // 1. Cek berdasarkan google_id
        $existingUser = User::where('google_id', $googleUser->getId())->first();

        if ($existingUser) {
            Auth::login($existingUser);
            return redirect()->intended('/welcome');
        }

        // 2. Cek berdasarkan email yang sama
        $userEmail = $googleUser->getEmail();
        if ($userEmail) {
            $userByEmail = User::where('email', $userEmail)->first();
            if ($userByEmail) {
                $userByEmail->google_id = $googleUser->getId();
                $userByEmail->save();
                Auth::login($userByEmail);
                return redirect()->intended('/welcome');
            }
        }

        // 3. Daftarkan akun baru jika belum ada
        $name = $googleUser->getName() ?: ($googleUser->getNickname() ?: 'User Google');
        $raw  = (array) ($googleUser->user ?? []);
        $firstName = $raw['given_name'] ?? $name;
        $lastName  = $raw['family_name'] ?? null;
        $finalEmail = $userEmail ?: ($googleUser->getId() . '@google.oauth');

        $newUser = User::create([
            'name'         => $name,
            'first_name'   => $firstName,
            'last_name'    => $lastName,
            'email'        => $finalEmail,
            'google_id'    => $googleUser->getId(),
            'password'     => Hash::make(Str::random(24)),
        ]);

        Auth::login($newUser);

        return redirect()->intended('/welcome');
    }

    /**
     * Redirect ke halaman autentikasi Facebook.
     */
    public function redirectToFacebook(Request $request)
    {
        if ($request->filled('from')) {
            session(['social_auth_from' => $request->query('from')]);
        }
        return Socialite::driver('facebook')->redirect();
    }

    /**
     * Handle callback dari Facebook OAuth.
     */
    public function handleFacebookCallback()
    {
        $redirectRoute = session('social_auth_from') === 'signup' ? 'signup' : 'signin';

        try {
            $facebookUser = Socialite::driver('facebook')->stateless()->user();
        } catch (\Exception $e) {
            Log::error('Facebook OAuth Callback Error: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            return redirect()->route($redirectRoute)->withErrors([
                'social_login' => 'Gagal autentikasi dengan Facebook. (' . $e->getMessage() . ')'
            ]);
        }

        // 1. Cek berdasarkan facebook_id
        $existingUser = User::where('facebook_id', $facebookUser->getId())->first();

        if ($existingUser) {
            Auth::login($existingUser);
            return redirect()->intended('/welcome');
        }

        // 2. Cek berdasarkan email yang sama
        $userEmail = $facebookUser->getEmail();
        if ($userEmail) {
            $userByEmail = User::where('email', $userEmail)->first();
            if ($userByEmail) {
                $userByEmail->facebook_id = $facebookUser->getId();
                $userByEmail->save();
                Auth::login($userByEmail);
                return redirect()->intended('/welcome');
            }
        }

        // 3. Daftarkan akun baru jika belum ada
        $name = $facebookUser->getName() ?: ($facebookUser->getNickname() ?: 'User Facebook');
        $finalEmail = $userEmail ?: ($facebookUser->getId() . '@facebook.oauth');

        $newUser = User::create([
            'name'        => $name,
            'email'       => $finalEmail,
            'facebook_id' => $facebookUser->getId(),
            'password'    => Hash::make(Str::random(24)),
        ]);

        Auth::login($newUser);

        return redirect()->intended('/welcome');
    }
}
