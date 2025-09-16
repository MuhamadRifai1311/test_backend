<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{

    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('user.index');
        }

        return view('auth.login');
    }
    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        $user = User::where('email', $request->email)->first();

        $password = $request->password;

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user);
            return redirect()->route('user.index');
        }

        return redirect()->back()->with('error', 'Email dan Password yang dimasukkan salah');
    }

    public function logout()
    {

        Auth::logout();

        return redirect()->route('login')->with('success', 'Anda berhasil Logout!');
    }
}