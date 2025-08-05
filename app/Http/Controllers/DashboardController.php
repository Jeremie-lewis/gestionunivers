<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Admin;
use App\Models\Enseignant;
use App\Models\Etudiant;
use App\Models\Payment;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = Auth::user();
        
        // Rediriger vers le tableau de bord spécifique au rôle
        switch ($user->role) {
            case 'etudiant':
                return $this->studentDashboard();
            case 'enseignant':
                return $this->teacherDashboard();
            case 'admin':
                return $this->adminDashboard();
            default:
                return redirect()->route('login')->with('error', 'Rôle utilisateur non reconnu.');
        }
    }

    /**
     * Show the student dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function studentDashboard()
    {
        $user = Auth::user();
        $etudiant = $user->etudiant;

        if (!$etudiant) {
            return redirect()->route('login')->with('error', 'Profil étudiant non trouvé.');
        }

        // Données pour le tableau de bord étudiant
        $data = [
            'user' => $user,
            'etudiant' => $etudiant,
            'stats' => [
                'courses_enrolled' => 6,
                'assignments_pending' => 3,
                'average_grade' => 15.5,
                'attendance_rate' => 92,
            ],
            'recent_activities' => [
                [
                    'type' => 'assignment',
                    'title' => 'Devoir soumis',
                    'description' => 'Devoir de Programmation Web soumis',
                    'date' => now()->subHours(2),
                    'status' => 'completed'
                ],
                [
                    'type' => 'grade',
                    'title' => 'Note reçue',
                    'description' => 'Examen de Base de Données - Note: 16/20',
                    'date' => now()->subDays(1),
                    'status' => 'completed'
                ],
                [
                    'type' => 'message',
                    'title' => 'Message reçu',
                    'description' => 'Question sur le projet final',
                    'date' => now()->subDays(1),
                    'status' => 'new'
                ],
            ],
            // Autres données nécessaires pour le tableau de bord étudiant
        ];

        return view('dashboard.etudiant', $data);
    }

    /**
     * Show the teacher dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function teacherDashboard()
    {
        $user = Auth::user();
        $enseignant = $user->enseignant;

        if (!$enseignant) {
            return redirect()->route('login')->with('error', 'Profil enseignant non trouvé.');
        }

        // Données pour le tableau de bord enseignant
        $data = [
            'user' => $user,
            'enseignant' => $enseignant,
            'stats' => [
                'total_students' => 156,
                'courses_taught' => 4,
                'assignments_to_grade' => 23,
                'average_class_performance' => 14.2,
            ],
            'recent_activities' => [
                [
                    'type' => 'submission',
                    'title' => 'Nouvelles soumissions',
                    'description' => '12 devoirs soumis pour Programmation Web',
                    'date' => now()->subHours(2),
                    'status' => 'pending'
                ],
                [
                    'type' => 'grade',
                    'title' => 'Notes publiées',
                    'description' => 'Examen de Base de Données - 45 étudiants',
                    'date' => now()->subDays(1),
                    'status' => 'completed'
                ],
            ],
            'upcoming_classes' => [
                [
                    'course' => 'Programmation Web',
                    'class' => 'L3 Informatique',
                    'date' => now()->addDays(1),
                    'time' => '10:00',
                    'location' => 'Salle 105'
                ],
                [
                    'course' => 'Base de Données',
                    'class' => 'L2 Informatique',
                    'date' => now()->addDays(2),
                    'time' => '14:00',
                    'location' => 'Labo Info 2'
                ],
            ],
            'courses' => [
                [
                    'name' => 'Programmation Web',
                    'level' => 'L3',
                    'students' => 42,
                    'completion' => 75
                ],
                [
                    'name' => 'Base de Données',
                    'level' => 'L2',
                    'students' => 38,
                    'completion' => 60
                ],
                [
                    'name' => 'Algorithmes',
                    'level' => 'L1',
                    'students' => 45,
                    'completion' => 85
                ],
                [
                    'name' => 'Projet Tutoré',
                    'level' => 'M1',
                    'students' => 31,
                    'completion' => 40
                ],
            ]
        ];

        return view('dashboard.enseignant', $data);
    }

    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function adminDashboard()
    {
        $user = Auth::user();
        $admin = $user->admin;

        if (!$admin) {
            return redirect()->route('login')->with('error', 'Profil administrateur non trouvé.');
        }

        // Données pour le tableau de bord administrateur
        $data = [
            'user' => $user,
            'admin' => $admin,
            'stats' => [
                'total_users' => User::count(),
                'total_students' => Etudiant::count(),
                'total_teachers' => Enseignant::count(),
                'total_admins' => Admin::count(),
                'new_registrations_today' => User::whereDate('created_at', today())->count(),
                'pending_payments' => Payment::count(), // Simulation
                'system_uptime' => '99.9%',
                'active_sessions' => count((array) session()->all()),
            ],
            'recent_activities' => [
                [
                    'type' => 'registration',
                    'title' => 'Nouvelle inscription',
                    'description' => 'Jean Dupont - Étudiant L1 Informatique',
                    'date' => now()->subMinutes(30),
                    'status' => 'new'
                ],
                [
                    'type' => 'payment',
                    'title' => 'Paiement reçu',
                    'description' => 'Frais d\'inscription - Marie Martin',
                    'date' => now()->subHours(1),
                    'status' => 'completed'
                ],
                [
                    'type' => 'system',
                    'title' => 'Maintenance système',
                    'description' => 'Sauvegarde automatique effectuée',
                    'date' => now()->subHours(6),
                    'status' => 'completed'
                ],
            ],
            'pending_tasks' => [

                [
                    'title' => 'Gérer les utilisateurs',
                    'count' => count((array) User::where('role', '!=', 'admin')->get()),
                    'priority' => 'medium',
                    'url' => '/admin/users'
                ],
                [
                    'title' => 'Vérifier les paiements',
                    'count' => count((array) Payment::pending()->get()),
                    'priority' => 'medium',
                    'url' => '/admin/payments'
                ],
            ],
            'system_status' => [
                'database' => 'operational',
                'payment_gateway' => 'operational',
                'email_service' => 'operational',
                'backup_system' => 'operational',
            ],
            'recent_registrations' => User::with(['etudiant', 'enseignant', 'admin'])
                ->latest()
                ->take(5)
                ->get()
        ];

        return view('dashboard.admin', $data);
    }

    /**
     * Show user profile.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function profile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Charger les relations selon le rôle
        switch ($user->role) {
            case 'etudiant':
                $user->load('etudiant');
                break;
            case 'enseignant':
                $user->load('enseignant');
                break;
            case 'admin':
                $user->load('admin');
                break;
        }

        return view('dashboard.profile', compact('user'));
    }

    /**
     * Update user profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'username' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'username' => $request->last_name,
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Show settings page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function settings()
    {
        $user = Auth::user();
        return view('dashboard.settings', compact('user'));
    }

    /**
     * Get dashboard statistics for API.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStats()
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'etudiant':
                return response()->json([
                    'courses_enrolled' => 6,
                    'assignments_pending' => 3,
                    'average_grade' => 15.5,
                    'attendance_rate' => 92,
                ]);

            case 'enseignant':
                return response()->json([
                    'total_students' => 156,
                    'courses_taught' => 4,
                    'assignments_to_grade' => 23,
                    'average_class_performance' => 14.2,
                ]);

            case 'admin':
                return response()->json([
                    'total_users' => User::count(),
                    'total_students' => Etudiant::count(),
                    'total_teachers' => Enseignant::count(),
                    'new_registrations_today' => User::whereDate('created_at', today())->count(),
                ]);

            default:
                return response()->json(['error' => 'Rôle non reconnu'], 403);
        }
    }

     public function getpayment()
    {
        $user = Auth::user();
        $etudiant = $user->etudiant; // Récupérer l'étudiant lié à l'utilisateur

        // Si l'utilisateur n'est pas un étudiant enregistré, vous pouvez le rediriger
        // ou afficher un message d'erreur. Pour l'instant, nous supposons qu'il l'est.
        if (!$etudiant) {
            // Optionnel: Rediriger vers une page d'enregistrement étudiant ou afficher une erreur
            return redirect()->route('register')->with('error', 'Votre profil étudiant n\'est pas configuré.');
        }

        // La logique de vérification de paiement est maintenant gérée par la méthode hasPaidInscription() du modèle Etudiant
        $hasPaidInscription = $etudiant->hasPaidInscription();

        return view('dashboard.etudiant', compact('user', 'etudiant', 'hasPaidInscription'));
    }
    
}

