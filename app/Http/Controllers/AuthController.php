<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3',
        ], [
            'email.email' => 'Format email tidak valid!',
            'password.min' => 'Password minimal 3 karakter!',
        ]);

        $user = User::where('email', $request->email)->first();

        // Jika user belum ada → buat otomatis
        if (!$user) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => 'user', // ✅ FIX ROLE
            ]);
        } else {
            // cek password
            if (!Hash::check($request->password, $user->password)) {
                return back()->with('error', 'Password salah!');
            }
        }

        // SIMPAN SESSION
        session([
            'login' => true,
            'user_id' => $user->id,
            'name' => $user->name,
            'role' => $user->role, // ✅ FIX ROLE
        ]);

        return redirect('/dashboard');
    }

    public function dashboard()
    {
        // CEK ROLE UNTUK DASHBOARD
        if (session('role') == 'admin') {
            return view('dashboard'); // admin dashboard
        }

        return view('dashboard-user'); // user dashboard
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}