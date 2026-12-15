<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function daftar()
    {
        return view('auth.daftar');
    }

    public function prosesDaftar(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'jenis_kelamin.required' => 'Silakan pilih jenis kelamin.',
            'jenis_kelamin.in' => 'Pilihan jenis kelamin tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'jenis_kelamin' => $request->jenis_kelamin,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang di AgroLoka!');
    }

    public function masuk()
    {
        return view('auth.masuk');
    }

    public function prosesMasuk(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt(array_merge($credentials, ['status_aktif' => true]), $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'guru') {
                return redirect()->route('guru.dashboard')
                    ->with('success', 'Selamat datang kembali, Guru!');
            }

            return redirect()->route('dashboard')
                ->with('success', 'Berhasil masuk ke AgroLoka!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi salah, atau akun tidak aktif.',
            ])
            ->onlyInput('email');
    }

    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $emailTerverifikasi = $googleUser->user['verified_email'] ?? false;

            if (!$emailTerverifikasi || !$googleUser->getEmail()) {
                return redirect()->route('masuk')
                    ->withErrors(['email' => 'Akun Google harus memiliki email terverifikasi.']);
            }

            $user = User::where('google_id', $googleUser->getId())->first();

            if (!$user) {
                $user = User::where('email', $googleUser->getEmail())->first();

                if ($user) {
                    if ($user->google_id && $user->google_id !== $googleUser->getId()) {
                        return redirect()->route('masuk')
                            ->withErrors(['email' => 'Akun Google tidak dapat dihubungkan dengan akun ini.']);
                    }

                    $user->google_id = $googleUser->getId();
                    $user->email_verified_at = $user->email_verified_at ?? now();
                    $user->save();
                } else {
                    $user = User::create([
                        'name' => $googleUser->getName() ?: 'Pengguna AgroLoka',
                        'email' => $googleUser->getEmail(),
                        'google_id' => $googleUser->getId(),
                        'email_verified_at' => now(),
                        'password' => Hash::make(Str::random(40)),
                        'role' => 'siswa',
                    ]);
                }
            }

            if (!$user->status_aktif) {
                return redirect()->route('masuk')
                    ->withErrors(['email' => 'Akun kamu sedang tidak aktif.']);
            }

            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'guru') {
                return redirect()->route('guru.dashboard')
                    ->with('success', 'Berhasil masuk menggunakan Google!');
            }

            return redirect()->route('dashboard')
                ->with('success', 'Berhasil masuk menggunakan Google!');

        } catch (\Throwable $e) {
            return redirect()->route('masuk')
                ->withErrors(['email' => 'Login Google gagal. Silakan coba lagi.']);
        }
    }

    public function lupaPassword()
    {
        return view('auth.lupa-password');
    }

    public function kirimLinkReset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function formResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('masuk')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function keluar(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')
            ->with('success', 'Anda berhasil keluar dari AgroLoka.');
    }
}
