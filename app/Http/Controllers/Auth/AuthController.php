<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Support\Notifier;
use App\Support\Site;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    public function showLogin()
    {
        $this->seo('Client Login | ISP Technologies SA');

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'These credentials do not match our records.']);
        }

        $user = Auth::user();
        if (! $user->email_verified_at) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            session(['pending_verification' => $user->email]);

            return redirect()->route('login')->withErrors(['email' => 'Please verify your email address first. Check your inbox for the verification link.'])->with('resend', $user->email);
        }
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'Your account is awaiting activation by our team. We will notify you by email once it is active.']);
        }

        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);
        ActivityLog::record('login', $user->email.' signed in');

        return redirect()->intended($user->isAdmin() ? route('admin.dashboard') : route('account.dashboard'));
    }

    public function showRegister()
    {
        $this->seo('Register | ISP Technologies SA', 'Create a client account to log support tickets, track orders and receive priority support.');

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:users,email',
            'phone' => 'nullable|string|max:40',
            'company' => 'nullable|string|max:160',
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
            'website' => 'prohibited',
        ]);
        unset($data['website']);

        $user = User::create($data + ['role' => 'client', 'is_active' => false]);
        $this->sendVerification($user);
        ActivityLog::record('register', $user->email.' registered');
        Notifier::admin('New client registration: '.$user->name, 'emails.user-registered', ['user' => $user]);

        return redirect()->route('login')->with('success', 'Account created. We emailed you a verification link. Once verified, our team will activate your account.');
    }

    protected function sendVerification(User $user): void
    {
        $url = URL::temporarySignedRoute('verification.verify', now()->addDays(3), ['id' => $user->id, 'hash' => sha1($user->email)]);
        Notifier::send($user->email, 'Verify your email address', 'emails.verify', ['user' => $user, 'url' => $url]);
    }

    public function verify(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);
        abort_unless(hash_equals(sha1($user->email), (string) $hash), 403);

        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
            if (Site::get('require_admin_approval', '1') !== '1') {
                $user->is_active = true;
            }
            $user->save();
            ActivityLog::record('verify', $user->email.' verified email');
            Notifier::admin('Client verified email: '.$user->name, 'emails.user-registered', ['user' => $user, 'verified' => true]);
        }

        $msg = $user->is_active
            ? 'Email verified. You can now sign in.'
            : 'Email verified. Your account now awaits activation by our team. We will email you as soon as it is ready.';

        return redirect()->route('login')->with('success', $msg);
    }

    public function resend(Request $request)
    {
        $user = User::where('email', $request->input('email'))->whereNull('email_verified_at')->first();
        if ($user) {
            $this->sendVerification($user);
        }

        return redirect()->route('login')->with('success', 'If that account needs verification, a new link has been sent.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgot()
    {
        $this->seo('Forgot Password | ISP Technologies SA');

        return view('auth.forgot');
    }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));

        return back()->with('success', 'If that email exists, a password reset link is on its way.');
    }

    public function showReset(Request $request, string $token)
    {
        $this->seo('Reset Password | ISP Technologies SA');

        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required', 'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function ($user, $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password reset. You can now sign in.')
            : back()->withErrors(['email' => 'This reset link is invalid or has expired.']);
    }
}
