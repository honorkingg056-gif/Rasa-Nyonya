<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan halaman login form
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if (Auth::attempt([$loginField => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            return $this->redirectBasedOnRole(Auth::user()->role);
        }

        return back()->withErrors([
            'email' => 'Email/No. HP atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman form registrasi
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Proses Registrasi
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $user = User::create([
                    'email'    => $request->email,
                    'password' => Hash::make($request->password),
                    'role'     => 'customer',
                ]);

                Customer::create([
                    'user_id' => $user->id_user, 
                    'name'    => $request->name,
                    'phone'   => $request->phone,
                    'address' => $request->address,
                ]);

                Auth::login($user);
            });

            return redirect()->route('customer.catalog')->with('success', 'Akun berhasil dibuat! Selamat datang di Rasa Nyonya.');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal mendaftarkan akun: ' . $e->getMessage()]);
        }
    }

    /**
     * PROSES LOGOUT (TAMBAHAN UTAMA)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    // Helper redirect sesuai role
    private function redirectBasedOnRole(string $role)
    {
        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'courier' => redirect()->route('courier.dashboard'),
            default   => redirect()->route('customer.catalog'),
        };
    }
}