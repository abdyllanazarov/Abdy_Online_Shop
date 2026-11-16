<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        if ($request->query('redirect') === 'cart') {
            session(['url.intended' => route('cart.index')]);
        }

        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', __('Welcome back!'));
        }

        return back()->withErrors([
            'email' => __('The provided credentials do not match our records.'),
        ])->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        if ($request->query('redirect') === 'cart') {
            session(['url.intended' => route('cart.index')]);
        }

        return view('auth.register');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('success', __('Registration successful!'));
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', __('You have been logged out.'));
    }

    /**
     * Show the forgot password / send code form.
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Generate and send 6-digit confirmation code to email.
     */
    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Find or create a user for this email so anyone can enter by email code
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Auto-create user if not found so they can enter immediately!
            $user = User::create([
                'name' => explode('@', $request->email)[0],
                'email' => $request->email,
                'password' => Hash::make(bin2hex(random_bytes(8))),
                'is_admin' => false,
            ]);
        }

        $code = (string) random_int(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(15);

        $user->reset_code = $code;
        $user->reset_code_expires_at = $expiresAt;
        $user->save();

        // Store only the email address in session for the reset form
        session([
            'reset_email' => $user->email,
        ]);

        logger()->info("Password reset code generated for {$user->email}: [{$code}]");

        // Attempt sending email via Laravel Mail to the user's Gmail address
        try {
            Mail::to($user->email)->send(new ResetPasswordCodeMail($code, $user->name));
            return redirect()->route('password.reset')->with('status', __('Password reset code has been sent to your email.') . ' (' . $user->email . ')');
        } catch (\Throwable $e) {
            logger()->error('Mail send error: ' . $e->getMessage());
            return redirect()->route('password.reset')->withErrors([
                'code' => 'Не удалось доставить письмо на ' . $user->email . ': ' . \Illuminate\Support\Str::limit($e->getMessage(), 120) . '. Настройте Gmail SMTP (Google App Password) в меню "⚡ Admin Panel" -> "📧 Настройки почты" или в .env'
            ]);
        }
    }

    /**
     * Show the code entry form.
     */
    public function showResetPassword()
    {
        return view('auth.reset-password');
    }

    /**
     * Verify 6-digit code: logs the user directly in and optionally changes password!
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'code' => ['required', 'string', 'size:6'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $user = User::where('email', $request->email)
            ->where('reset_code', $request->code)
            ->where('reset_code_expires_at', '>=', Carbon::now())
            ->first();

        if (!$user) {
            return back()->withErrors([
                'code' => __('Invalid or expired confirmation code.'),
            ])->withInput($request->only('email'));
        }

        // If user entered a new password, update it
        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        // Reset the code
        $user->reset_code = null;
        $user->reset_code_expires_at = null;
        $user->save();

        // DIRECT LOGIN! User enters the account upon writing the code!
        Auth::login($user);
        $request->session()->regenerate();
        session()->forget(['reset_email', 'demo_code']);

        return redirect()->intended(route('home'))->with('success', __('Welcome back!') . ' ' . $user->name);
    }
}
