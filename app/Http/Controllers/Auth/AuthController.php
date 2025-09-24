<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Redirect based on role
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak valid.'])
            ->withInput($request->only('email'));
    }

    /**
     * Show registration form
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:200',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|max:13',
            'usia' => 'required|integer|min:9',
            'password' => 'required|string|min:6|confirmed',
            'deskripsi' => 'nullable|string',
            'photo_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }


        $photoPath = null;
        if ($request->hasFile('photo_path')) {
            $photoPath = $request->file('photo_path')->store('photos', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'usia' => $request->usia,
            'password' => Hash::make($request->password),
            'deskripsi' => $request->deskripsi,
            'photo_path' => $photoPath,
            'role' => User::exists() ? 'user':'admin',
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Akun berhasil dibuat! Silahkan login untuk melanjutkan!');
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Redirect user based on their role
     */
    private function redirectBasedOnRole(User $user): RedirectResponse
    {
        $message = "Selamat datang, {$user->name}!";

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard')->with('success', $message);
            case 'konselor':
                return redirect()->route('konselor.dashboard')->with('success', $message);
            case 'user':
                return redirect()->route('user.dashboard')->with('success', $message);
            default:
                return redirect()->route('dashboard')->with('success', $message);
        }
    }
}