<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginAlertMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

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
     |  LOGIN
     | ========================================================= */

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        try {
            $requestedRole = $request->input('role', 'student');

            if (! Auth::attempt($credentials + ['status' => 'active'], $request->boolean('remember'))) {
                return $this->handleAuthFailure($credentials);
            }

            $request->session()->regenerate();
            $user = $request->user();
            $user->forceFill(['last_login_at' => now()])->save();

            // ==========================================
            // SEND LOGIN ALERT EMAIL
            // ==========================================
            try {
                Mail::to($user->email)->queue(new LoginAlertMail($user, $request->ip()));
            } catch (\Throwable $e) {
                report($e); // Don't block login if email fails
            }
            // ==========================================

            $route = $this->resolveDashboardRoute($user);

            if (! $route) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return $this->redirectToError(
                    'No dashboard is configured for your role. Please contact the ICT office.'
                );
            }

            // Clear any stale "intended" URL — we always land on the role dashboard.
            $request->session()->forget('url.intended');

            $actualRole = $user->role?->name;

            if ($requestedRole !== $actualRole) {
                Log::info('Role mismatch on login', [
                    'user_id'        => $user->id,
                    'actual_role'    => $actualRole,
                    'requested_role' => $requestedRole,
                    'ip'             => $request->ip(),
                ]);

                return redirect()
                    ->route($route)
                    ->with(
                        'status',
                        'Welcome back, ' . $user->name . '. You signed in as ' . $actualRole
                        . ' — we\'ve taken you to your ' . $actualRole . ' dashboard.'
                    );
            }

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

    private function handleAuthFailure(array $credentials)
    {
        $user    = User::where('email', $credentials['email'])->first();
        $message = 'These credentials do not match our records.';

        if ($user && Hash::check($credentials['password'], $user->password)) {
            $message = match ($user->status) {
                'pending'   => 'Your account is awaiting approval by the school administrator.',
                'suspended' => 'Your account has been suspended. Contact the school office.',
                default     => 'Your account is not active. Please contact the ICT office.',
            };
        }

        return $this->redirectToError($message);
    }
}