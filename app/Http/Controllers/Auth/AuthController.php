<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Admin;
use App\Models\Enseignant;
use App\Models\Etudiant;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{

    protected $redirectTo = '/dashboard';


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    // ... (ajoute ici les autres méthodes de validation, création, login, etc. selon ton besoin)

    /**
     * Crée un nouvel utilisateur après une inscription valide.
     *
     * @param  array  $data
     * @return \App\Models\User
     */

public function create(Request $request)
{
    $data = $request->all();

    $user = User::create([
        'username' => $data['username'] ?? '',
        'email' => $data['email'],
        'phone' => $data['phone'] ?? null,
        'password' => Hash::make($data['password']),
        'role' => $data['role'] ?? 'etudiant',
        'status' => 'active',
        'email_verified_at' => now(),
        'last_login_at' => now(),
        'profile_picture' => $data['profile_picture'] ?? null,
    ]);

    // Création dans la table du rôle avec champs supplémentaires
    switch ($user->role) {
        case 'admin':
            Admin::create([
                'user_id' => $user->id,
                'service' => $data['admin_department'] ?? null,
                'position' => $data['admin_position'] ?? null,
            ]);
        break;
        case 'enseignant':
            Enseignant::create([
                'user_id' => $user->id,
                'department' => $data['department'] ?? null,
                'position' => $data['position'] ?? null,
                'specialization' => $data['specialization'] ?? null,
            ]);
        break;
        case 'etudiant':
        default:
        Etudiant::create([
                'user_id' => $user->id,
                'major' => $data['major'] ?? null,
               'level' => $data['level'] ?? null,
        ]);
        break;
    }

    Auth::login($user);

    // Redirection selon le rôle
    switch ($user->role) {
        case 'admin':
            return redirect()->route('dashboard.admin');
        case 'enseignant':
            return redirect()->route('dashboard.enseignant');
        case 'etudiant':
        default:
            return redirect()->route('dashboard.etudiant');
    }
}  

    /**
     * Authentifie un utilisateur.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Redirection selon le rôle
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('dashboard.admin');
                case 'enseignant':
                    return redirect()->route('dashboard.enseignant');
                case 'etudiant':
                default:
                    return redirect()->route('dashboard.etudiant');
            }
        }

        return back()->withErrors([
            'email' => 'Identifiants invalides.',
        ])->withInput($request->only('email'));
    }

}
