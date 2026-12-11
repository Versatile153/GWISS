<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginAlertMail;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    /* =========================================================
     |  VIEWS
     | ========================================================= */

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showLoginForm()
    {
        return $this->showLogin();
    }

    public function showError()
    {
        return view('auth.error', [
            'message' => session('auth_error', 'Something went wrong. Please try again.'),
            'title'   => session('auth_error_title', 'Sign-in problem'),
            'debug'   => session('auth_error_debug'),
        ]);
    }

    /* =========================================================
     |  LOGIN  (one form for students, parents, staff and admins)
     |
     |  The "login" field accepts either:
     |    - an email address            (parents, staff, admins, students with an email)
     |    - a student admission number  (students)
     |  Whoever the account belongs to, they land on their own dashboard.
     | ========================================================= */

    public function login(Request $request)
    {
        $data = $request->validate([
            'login'    => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required'    => 'Enter your email address or admission number.',
            'password.required' => 'Enter your password.',
        ]);

        $login = trim($data['login']);

        // Throttle repeated guesses for the same login from the same device
        $throttleKey = Str::lower($login) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($throttleKey) / 60));

            return $this->redirectToError(
                "Too many sign-in attempts. Please wait {$minutes} minute(s) and try again.",
                'Please wait a moment'
            );
        }

        try {
            $account = $this->findAccount($login);

            // Sign in by the account's id, so email and admission number follow exactly the same path
            $signedIn = $account && Auth::attempt(
                ['id' => $account->id, 'password' => $data['password'], 'status' => 'active'],
                $request->boolean('remember')
            );

            if (! $signedIn) {
                RateLimiter::hit($throttleKey, 300);

                return $this->handleAuthFailure($account, $data['password']);
            }

            RateLimiter::clear($throttleKey);

            $request->session()->regenerate();
            $user = $request->user();
            $user->forceFill(['last_login_at' => now()])->save();

            // Login alert email (never blocks sign-in)
            if (! empty($user->email)) {
                try {
                    Mail::to($user->email)->queue(new LoginAlertMail($user, $request->ip()));
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            $route = $this->resolveDashboardRoute($user);

            if (! $route) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return $this->redirectToError(
                    'No dashboard is configured for your role. Please contact the ICT office.'
                );
            }

            // Always land on the role dashboard, not a stale "intended" URL
            $request->session()->forget('url.intended');

            return redirect()->route($route);
        } catch (\Throwable $e) {
            report($e);

            return $this->redirectToError(
                'We could not sign you in right now. Please try again, or contact the ICT office if it continues.',
                'Sign-in problem',
                $e
            );
        }
    }

    /* =========================================================
     |  LOGOUT
     | ========================================================= */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /* =========================================================
     |  HELPERS
     | ========================================================= */

    /**
     * Find the user account for what was typed in the login box.
     * An "@" means email; anything else is treated as a student admission number.
     */
    private function findAccount(string $login): ?User
    {
        if (str_contains($login, '@')) {
            return User::where('email', $login)->first();
        }

        // Admission numbers: ignore spaces and letter case ("gwiss/2026/0123" works too)
        $admission = mb_strtolower(preg_replace('/\s+/', '', $login));

        return Student::with('user')
            ->whereRaw('LOWER(admission_number) = ?', [$admission])
            ->first()
            ?->user;
    }

    private function redirectToError(string $message, string $title = 'Sign-in problem', ?\Throwable $e = null)
    {
        $debug = null;

        if ($e && ! app()->environment('production')) {
            $debug = [
                'class'   => get_class($e),
                'message' => $e->getMessage(),
                'file'    => $e->getFile() . ':' . $e->getLine(),
            ];
        }

        return redirect()
            ->route('auth.error')
            ->with('auth_error', $message)
            ->with('auth_error_title', $title)
            ->with('auth_error_debug', $debug)
            ->with('url.intended', null);
    }

    private function resolveDashboardRoute(User $user): ?string
    {
        $route = method_exists($user, 'getDashboardRoute')
            ? $user->getDashboardRoute()
            : null;

        if (! $route) {
            $roleName  = $user->role?->name;
            $candidate = $roleName ? 'portal.' . $roleName . '.dashboard' : null;

            if ($candidate && Route::has($candidate)) {
                $route = $candidate;
            }
        }

        return $route ?: null;
    }

    private function handleAuthFailure(?User $user, string $password)
    {
        $message = 'These credentials do not match our records.';

        // Only reveal the account's status once the password is correct
        if ($user && Hash::check($password, $user->password)) {
            $message = match ($user->status) {
                'pending'   => 'Your account is awaiting approval by the school administrator.',
                'suspended' => 'Your account has been suspended. Contact the school office.',
                default     => 'Your account is not active. Please contact the ICT office.',
            };
        }

        return $this->redirectToError($message);
    }
}