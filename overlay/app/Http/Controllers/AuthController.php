<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function loginForm() { return view('auth.login'); }
    public function registerForm() { return view('auth.register'); }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred + ['is_active' => true], $r->boolean('remember'))) {
            return back()->withInput($r->only('email'))
                ->with('error', 'Email/kata sandi salah atau akun dinonaktifkan.');
        }

        $r->session()->regenerate();

        return redirect()->intended($this->homeFor(Auth::user()));
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name'       => 'required|max:100',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:6|confirmed',
            'role'       => 'required|in:buyer,seller',
            'store_name' => 'required_if:role,seller|nullable|max:100',
        ]);

        $user = User::create($r->only('name', 'email', 'password', 'role'));

        if ($user->role === 'seller') {
            Store::create([
                'user_id' => $user->id,
                'name'    => $d['store_name'],
                'slug'    => Str::slug($d['store_name']) . '-' . Str::lower(Str::random(4)),
            ]);
        }

        Auth::login($user);

        return redirect($this->homeFor($user))->with('success', 'Akun berhasil dibuat.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function homeFor(User $u): string
    {
        return match ($u->role) {
            'admin'  => route('admin.dashboard'),
            'seller' => route('seller.dashboard'),
            default  => route('home'),
        };
    }
}
