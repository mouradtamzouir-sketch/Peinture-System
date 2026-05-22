<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // 🔑 LOGIN FORM
    public function loginForm()
    {
        return view('auth.login');
    }

    // 🔐 LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Email ou mot de passe incorrect');
        }

        // 👤 client verification (اختياري)
        if ($user->role === 'client' && !$user->hasVerifiedEmail()) {
            return back()->with('error', 'Please verify your email first');
        }

        // 🛠️ ouvrier خاصو approval
        if ($user->role === 'ouvrier' && $user->status !== 'active') {
            return back()->with('error', 'تم تسجيل طلبك، المرجو انتظار موافقة المسؤول');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect('/admin'),
            'client' => redirect('/client'),
            'ouvrier' => redirect('/ouvrier'),
            default => redirect('/')
        };
    }

    // 🚪 LOGOUT (FIXED)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // 📝 REGISTER FORM
    public function registerForm()
    {
        return view('auth.register');
    }

    // 🆕 REGISTER (client + ouvrier)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:client,ouvrier'
        ]);

        $role = $request->role;

        // 🟡 ouvrier pending
        $status = ($role === 'ouvrier') ? 'pending' : 'active';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'role' => $role,
            'status' => $status,
        ]);

        event(new Registered($user));

        // 🔔 notification
        if ($role === 'ouvrier') {
            Notification::create([
                'title' => '🛠️ New Ouvrier',
                'message' => $user->name . ' في انتظار الموافقة'
            ]);

            return redirect('/login')
                ->with('error', 'تم تسجيل طلبك، المرجو انتظار موافقة المسؤول');
        }

        // 👤 client يدخل مباشرة
        Auth::login($user);

        return redirect('/client');
    }

    public function redirectToGoogle()
{
        return Socialite::driver('google')->redirect();
}

    public function handleGoogleCallback(Request $request)
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        session([
            'google_user' => [
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
            ]
        ]);

        return redirect('/choose-role');
    }

    public function googleRegister(Request $request)
    {
        $request->validate([
            'role' => 'required|in:client,ouvrier'
        ]);

        $data = session('google_user');

        if (!$data) {
            return redirect('/login')->with('error', 'Session expired');
        }

        $user = User::where('email', $data['email'])->first();

        $role = $request->role;

        if (!$user) {

            // 🆕 create user
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt(str()->random(16)),
                'role' => $role,
                'status' => ($role === 'ouvrier') ? 'pending' : 'active',
                'email_verified_at' => now(),
            ]);

        } else {

            // 🔒 مهم: ما نلمسوش status إلا كان active
            if ($user->status !== 'active') {
                $user->status = ($role === 'ouvrier') ? 'pending' : 'active';
            }

            // نقدر نبدلو role فقط
            $user->role = $role;

            $user->save();
        }

        session()->forget('google_user');

        // 🛠️ ouvrier
        if ($role === 'ouvrier') {

            if ($user->status !== 'active') {
                Notification::create([
                    'title' => '🛠️ New Ouvrier',
                    'message' => $user->name . ' في انتظار الموافقة'
                ]);

                return redirect('/login')
                    ->with('error', 'تم تسجيل طلبك، المرجو انتظار موافقة المسؤول');
            }
        }

        // 👤 login عادي
        Auth::login($user);
        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect('/admin'),
            'client' => redirect('/client'),
            'ouvrier' => redirect('/ouvrier'),
            default => redirect('/')
        };
    }
    }