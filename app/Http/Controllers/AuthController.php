<?php

namespace App\Http\Controllers;

use App\Services\DashboardRedirectService;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        return view('auth.login');
    }

    public function login(Request $request, DashboardRedirectService $redirectService)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();

                $user = Auth::user();

                $user->update(['last_login_at' => now()]);

                if ($user->isBlocked()) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->withErrors([
                        'email' => 'حساب کاربری شما معلق شده است.',
                    ])->withInput();
                }

                return $redirectService->redirect($user);
            }

            return back()->withErrors([
                'email' => 'ایمیل یا رمز عبور صحیح نیست.',
            ])->withInput();

        } catch (\Exception $e) {
            Log::error('Login exception: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'خطایی در ورود رخ داده است.',
            ])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'phone' => 'required|string|size:11',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'lastname' => $validated['lastname'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            if (!$user) {
                return back()->with('error', 'خطا در ایجاد کاربر.');
            }

            $user->assignRole('member');

            \App\Models\UserProfile::create([
                'user_id' => $user->id,
                'phone' => $validated['phone'],
            ]);

            Auth::login($user);

            return redirect()->route('member.dashboard')->with('success', 'ثبت‌نام با موفقیت انجام شد. خوش آمدید.');

        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'ثبت‌نام ناموفق بود. لطفاً دوباره تلاش کنید.'])
                        ->withInput($request->except('password', 'password_confirmation'));
        }
    }

    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, ?string $token = null)
    {
        if (is_null($token)) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }
}
