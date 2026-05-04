<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $result = $this->attemptLogin($request, $credentials);

        if ($result === 'ok') {
            return redirect()->intended(
                Auth::user()->hasRole('admin,manager,kasir,kurir') ? route('admin.dashboard') : route('user.home')
            );
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    protected function attemptLogin(Request $request, array $credentials, ?string $requiredRole = null)
    {
        $user = User::where('email', $credentials['email'])->first();

        try {
            if (Auth::attempt($credentials, $request->boolean('remember'))) {
                $request->session()->regenerate();

                if ($requiredRole && Auth::user()->role !== $requiredRole) {
                    Auth::logout();
                    return 'not_role';
                }

                return 'ok';
            }
        } catch (\RuntimeException $e) {
            if ($user && $this->isLegacyPassword($user->password, $credentials['password'])) {
                if ($requiredRole && $user->role !== $requiredRole) {
                    return 'not_role';
                }

                $user->password = Hash::make($credentials['password']);
                $user->save();

                Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                return 'ok';
            }

            throw $e;
        }

        return false;
    }

    protected function isLegacyPassword(string $storedPassword, string $password): bool
    {
        if (preg_match('/^\$2[aby]\$.{56}$/', $storedPassword)) {
            return false;
        }

        return hash_equals($storedPassword, $password);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->route('user.home');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function showAdminRegister()
    {
        return view('auth.admin-register');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $result = $this->attemptLogin($request, $credentials, 'admin');

        if ($result === 'ok') {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($result === 'not_role') {
            return back()->withErrors([
                'email' => 'Akun ini bukan admin.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function adminRegister(Request $request)
    {
        $adminCode = env('ADMIN_REGISTRATION_CODE', 'admin123');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:6'],
            'admin_code' => ['required', 'string'],
        ]);

        if ($data['admin_code'] !== $adminCode) {
            return back()->withErrors([
                'admin_code' => 'Kode registrasi admin salah.',
            ])->onlyInput('email');
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
