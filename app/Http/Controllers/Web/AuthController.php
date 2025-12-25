<?php

namespace App\Http\Controllers\Web;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use App\Rules\RecaptchaRule;
class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required|min:2',
            'g-recaptcha-response' => ['required', new RecaptchaRule()],
        ]);

        $key = 'login-attempts:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors([
                'email' => 'Demasiados intentos. Intenta de nuevo en ' . RateLimiter::availableIn($key) . ' segundos.',
            ]);
        }

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
             $user = Auth::user();
            if (strtolower($user->role) !== 'admin') {
                Auth::logout();
                RateLimiter::hit($key, 60);
                return back()->withErrors([
                    'email' => 'Contraseña incorrecta.',
                ])->withInput();
            }

            RateLimiter::clear($key);
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        RateLimiter::hit($key, 60);

        return back()->withErrors([
            'email' => 'Credenciales incorrectas.',
        ])->withInput();
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
