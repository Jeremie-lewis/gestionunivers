<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Etudiant;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // Statistiques
        $totalUsers = User::count();
        $activeUsers = User::where('active', true)->count(); // ou 'status' == 'actif'

        $stats = [
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
        ];

        // Liste des utilisateurs (optionnel : avec pagination)
        $users = User::paginate(10); // ou ->get() si pas de pagination

        return view('admin.users', compact('stats', 'users'));
    }

    public function etudiant()
    {
        // Statistiques
        $totaletudiant = Etudiant::count();

        $stats = [
            'total_etudiant' => $totaletudiant,
        ];

        // Liste des etudiants (optionnel : avec pagination)
        $etudiant = Etudiant::paginate(10); // ou ->get() si pas de pagination

        return view('admin.etudiant', compact('stats', 'etudiant'));
    }

    public function enseignant()
    {
        // Statistiques
        $totalenseignant = Enseignant::count();

        $stats = [
            'total_enseignant' => $totalenseignant,
        ];

        // Liste des enseignants (optionnel : avec pagination)
        $enseignant = Enseignant::paginate(10); // ou ->get() si pas de pagination

        return view('admin.enseignant', compact('stats', 'enseignant'));
    }

    public function payments()
    {
        $payments = DB::table('payments')->latest()->get();
        return view('admin.payment', compact('payments'));
    }
}
