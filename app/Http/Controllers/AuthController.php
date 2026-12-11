<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (!$remember) {
            Cookie::queue(Cookie::forget('nuscape_remember_email'));
        }

        $existingUser = User::where('email', $credentials['email'])->first();
        if ($existingUser && is_null($existingUser->password)) {
            return back()->withErrors([
                'email' => 'Akun ini terdaftar menggunakan Google. Silakan masuk lewat "Lanjutkan dengan Google" atau atur kata sandi melalui "Lupa kata sandi?".',
            ])->withInput($request->only('email', 'remember'));
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            $this->setAuthCookies($request, $user);

            if ($remember) {
                Cookie::queue('nuscape_remember_email', $credentials['email'], 43200);
            } else {
                Cookie::queue(Cookie::forget('nuscape_remember_email'));
            }

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ])->withInput($request->only('email', 'remember'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);
        $user->forceFill(['role' => 'user'])->save();

        Auth::login($user);
        $request->session()->regenerate();
        $this->setAuthCookies($request, $user);

        return redirect()->route('user.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di NUSCAPE.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $driver = Socialite::driver('google');
            if (app()->environment('local')) {
                $driver->setHttpClient(new Client(['verify' => false]));
            }

            $googleUser = $driver->user();

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $user->avatar ?: $googleUser->getAvatar(),
                ]);
            } else {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role' => 'user',
                    'password' => null,
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();
            $this->setAuthCookies($request, $user);

            return $this->redirectBasedOnRole($user)
                ->with('success', 'Selamat datang di NUSCAPE, ' . $user->name . '!');
        } catch (Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Autentikasi Google gagal. Pastikan konfigurasi Google OAuth di .env sudah sesuai.');
        }
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $request->validate(['email' => ['required', 'email']]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (Throwable $e) {
            return back()->withErrors([
                'email' => 'Gagal mengirim email reset: ' . $e->getMessage(),
            ])->withInput($request->only('email'));
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Tautan atur ulang kata sandi telah dikirim ke emailmu.');
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Tautan baru saja dikirim. Silakan tunggu 1 menit sebelum meminta lagi.',
            ])->withInput($request->only('email'));
        }

        return back()->withErrors([
            'email' => 'Email tidak ditemukan di sistem.',
        ])->withInput($request->only('email'));
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk.')
            : back()->withErrors(['email' => 'Token reset kata sandi tidak valid atau sudah kedaluwarsa.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Cookie::queue(Cookie::forget('nuscape_user_name'));
        Cookie::queue(Cookie::forget('nuscape_last_active'));
        Cookie::queue(Cookie::forget('nuscape_remember_email'));

        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    protected function setAuthCookies(Request $request, User $user): void
    {
        $request->session()->put('last_activity_time', time());
        Cookie::queue('nuscape_user_name', $user->name, 120);
        Cookie::queue('nuscape_last_active', now()->toDateTimeString(), 120);
    }

    protected function redirectBasedOnRole(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('user.dashboard');
    }
}
