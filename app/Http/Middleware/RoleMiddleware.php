<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        $user = Auth::user();

        // Vérifier si l'utilisateur a le rôle requis
        if ($user->role !== $role) {
            // Rediriger vers le tableau de bord approprié selon le rôle de l'utilisateur
            $redirectRoute = $this->getRedirectRoute($user->role);
            
            return redirect()->route($redirectRoute)->with('error', 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        return $next($request);
    }

    /**
     * Get the appropriate redirect route based on user role.
     *
     * @param  string  $userRole
     * @return string
     */
    private function getRedirectRoute($userRole)
    {
        switch ($userRole) {
            case 'etudiant':
                return 'dashboard.etudiant';
            case 'enseignant':
                return 'dashboard.enseignant';
            case 'admin':
                return 'dashboard.admin';
            default:
                return 'dashboard';
        }
    }
}

// Middleware pour vérifier plusieurs rôles
class MultiRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  ...$roles
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        $user = Auth::user();

        // Vérifier si l'utilisateur a l'un des rôles requis
        if (!in_array($user->role, $roles)) {
            // Rediriger vers le tableau de bord approprié selon le rôle de l'utilisateur
            $redirectRoute = $this->getRedirectRoute($user->role);
            
            return redirect()->route($redirectRoute)->with('error', 'Vous n\'avez pas les permissions nécessaires pour accéder à cette page.');
        }

        return $next($request);
    }

    /**
     * Get the appropriate redirect route based on user role.
     *
     * @param  string  $userRole
     * @return string
     */
    private function getRedirectRoute($userRole)
    {
        switch ($userRole) {
            case 'etudiant':
                return 'dashboard.etudiant';
            case 'ensignant':
                return 'dashboard.enseignant';
            case 'admin':
                return 'dashboard.admin';
            default:
                return 'dashboard';
        }
    }
}

// Middleware pour vérifier le statut de paiement des étudiants
class PaymentStatusMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Vérifier seulement pour les étudiants
        if ($user->role === 'etudiant') {
            $etudiant = $user->etudiant;
            
            if (!$etudiant) {
                return redirect()->route('login')->with('error', 'Profil étudiant non trouvé.');
            }

            // Vérifier si l'étudiant a effectué son paiement
            if (!$etudiant->payment_status || $etudiant->payment_status !== 'paid') {
                // Rediriger vers la page de paiement si ce n'est pas déjà la page de paiement
                if (!$request->routeIs('student.payment.*')) {
                    return redirect()->route('student.payment.index')
                        ->with('warning', 'Vous devez effectuer votre paiement pour accéder à cette fonctionnalité.');
                }
            }
        }

        return $next($request);
    }
}

// Middleware pour vérifier le statut du compte
class AccountStatusMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Vérifier si le compte est actif
        if (isset($user->status) && $user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Votre compte a été suspendu. Contactez l\'administration.');
        }

        // Vérifier si l'email est vérifié (optionnel)
        if (!$user->email_verified_at && config('auth.email_verification_required', false)) {
            return redirect()->route('verification.notice')
                ->with('warning', 'Vous devez vérifier votre adresse email pour continuer.');
        }

        return $next($request);
    }
}

// Middleware pour les permissions administrateur
class AdminPermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $permission
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $permission = null)
    {
        // Vérifier si l'utilisateur est authentifié et admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Accès non autorisé.');
        }

        $user = Auth::user();
        $admin = $user->admin;

        if (!$admin) {
            return redirect()->route('login')->with('error', 'Profil administrateur non trouvé.');
        }

        // Si une permission spécifique est requise
        if ($permission) {
            $permissions = [
                'super' => ['super_admin'],
                'users' => ['super_admin', 'user_manager'],
                'payments' => ['super_admin', 'finance_manager'],
                'reports' => ['super_admin', 'user_manager', 'finance_manager'],
                'system' => ['super_admin'],
            ];

            $allowedLevels = $permissions[$permission] ?? [];
            
            if (!in_array($admin->access_level, $allowedLevels)) {
                return redirect()->route('dashboard.admin')
                    ->with('error', 'Vous n\'avez pas les permissions nécessaires pour cette action.');
            }
        }

        return $next($request);
    }
}

