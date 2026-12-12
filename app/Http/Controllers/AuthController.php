<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($c, $r->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        return redirect()->intended($this->home(Auth::user()));
    }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100', 'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20', 'password' => 'required|min:6|confirmed',
        ]);
        $user = User::create($d + ['role' => 'pelanggan']);
        Auth::login($user);
        $r->session()->regenerate();
        return redirect()->route('catalog')->with('ok', 'Akun berhasil dibuat. Selamat berbelanja!');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home');
    }

    private function home(User $u): string
    {
        return match ($u->role) {
            'owner' => route('admin.dashboard'),
            'kantor', 'lapangan' => route('orders.index'),
            default => route('home'),
        };
    }
}
