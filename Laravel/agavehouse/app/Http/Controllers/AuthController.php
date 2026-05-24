<?php

// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('Auth.login');
    }

    public function showRegisterForm()
    {
        return view('Auth.register');
    }

    public function showlupaPassowrdForm()
    {
        return view('Auth.lupaPassword');
    }


    public function login_auth(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Cari user berdasarkan email
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            // Email tidak ditemukan
            return redirect()->back()->with('error', 'Email tidak ditemukan.');
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            // Password salah
            return redirect()->back()->with('error', 'Password salah.');
        }
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended('/')->with('success', '🌵 Selamat datang 🌵');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda berhasil logout.');
    }

    public function createuser(Request $request)
    {

        $validatedData = $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|string|email:dns|max:50',
            'phone_user' => 'required|string|max:15',
            'password' => 'required|string|min:8|confirmed'
        ]);

        // --- MULAI LOGIKA PEMBUATAN ID USER ---
        $username = $validatedData['username'];
        $initials = '';
        $words = explode(' ', trim($username));
        if (!empty($words[0])) {
            $initials = strtoupper(substr($words[0], 0, 1));
        } else if (strlen($username) > 0) {
            $initials = strtoupper(substr($username, 0, 1));
        }
        if (empty($initials)) {
            $initials = "U"; // Inisial default jika username tidak menghasilkan inisial
        }

        $datePart = Carbon::now()->format('ymd');
        $baseIdUser = $initials . $datePart;

        $latestUser = User::where('id_user', 'LIKE', $baseIdUser . '%')
            ->orderBy('id_user', 'desc')
            ->first();

        $sequence = 1; // Nomor urut default
        if ($latestUser) {
            $lastSequence = (int) substr($latestUser->id_user, -3);
            $sequence = $lastSequence + 1;
        }
        $generatedIdUser = $baseIdUser . str_pad($sequence, 3, '0', STR_PAD_LEFT);
        // --- AKHIR LOGIKA PEMBUATAN ID USER ---

        $user = User::create([
            'id_user'       => $generatedIdUser, // Menggunakan id_user yang sudah digenerate
            'username'      => $validatedData['username'],
            'email'         => $validatedData['email'],
            'phone_user'    => $validatedData['phone_user'],
            'password'      => Hash::make($validatedData['password']),
            'role'          => 'customer'
        ]);

        Auth::login($user);
        event(new Registered($user));
        return redirect('/');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }
}
