@extends('layouts.app')

@section('title', 'Inscription - GestEtud')

@section('content')
<style>
    :root {
        --primary-color: #2563eb;
        --primary-dark: #1d4ed8;
        --secondary-color: #64748b;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --light-bg: #f8fafc;
        --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        --border-radius: 12px;
    }

    * {
        font-family: 'Inter', sans-serif;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px 0;
    }

    .main-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .card {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.95);
    }

    .header-section {
        text-align: center;
        margin-bottom: 2rem;
    }

    .logo {
        width: 80px;
        height: 80px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .logo i {
        font-size: 2rem;
        color: white;
    }

    .main-title {
        color: #1e293b;
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .subtitle {
        color: var(--secondary-color);
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    .role-selection {
        margin-bottom: 2rem;
    }

    .role-card {
        border: 2px solid #e2e8f0;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .role-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .role-card:hover {
        border-color: var(--primary-color);
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(37, 99, 235, 0.2);
    }

    .role-card:hover::before {
        transform: scaleX(1);
    }

    .role-card.selected {
        border-color: var(--primary-color);
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), rgba(37, 99, 235, 0.1));
        transform: translateY(-3px);
    }

    .role-card.selected::before {
        transform: scaleX(1);
    }

    .role-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
        color: white;
        transition: all 0.3s ease;
    }

    .student-icon {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .teacher-icon {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .admin-icon {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }

    .role-title {
        font-weight: 600;
        font-size: 1.2rem;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .role-description {
        color: var(--secondary-color);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .form-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 2rem;
        margin-top: 2rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }

    .form-label {
        font-weight: 500;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .input-group-text {
        background: var(--light-bg);
        border: 2px solid #e5e7eb;
        border-right: none;
        color: var(--secondary-color);
    }

    .input-group .form-control {
        border-left: none;
    }

    .input-group:focus-within .input-group-text {
        border-color: var(--primary-color);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        border: none;
        border-radius: 8px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }

    .btn-outline-secondary {
        border: 2px solid #e5e7eb;
        color: var(--secondary-color);
        border-radius: 8px;
        padding: 0.75rem 2rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .additional-fields {
        display: none;
        animation: fadeIn 0.5s ease;
    }

    .additional-fields.show {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert {
        border: none;
        border-radius: 8px;
        padding: 1rem 1.5rem;
    }

    .alert-info {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(37, 99, 235, 0.1));
        color: var(--primary-color);
        border-left: 4px solid var(--primary-color);
    }

    .alert-danger {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.15));
        color: var(--danger-color);
        border-left: 4px solid var(--danger-color);
    }

    .invalid-feedback {
        display: block;
        color: var(--danger-color);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .is-invalid {
        border-color: var(--danger-color) !important;
    }

    .role-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: var(--primary-color);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .role-card.selected .role-badge {
        opacity: 1;
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<div class="container main-container">
    <!-- Header -->
    <div class="header-section">
        <div class="logo">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h1 class="main-title">Rejoignez GestEtud</h1>
        <p class="subtitle">Créez votre compte et choisissez votre rôle dans notre plateforme éducative</p>
    </div>

    <!-- Main Card -->
    <div class="card">
        <div class="card-body p-4">
            <!-- Role Selection -->
            <div class="role-selection">
                <h4 class="text-center mb-4" style="color: #1e293b; font-weight: 600;">
                    <i class="bi bi-person-badge me-2"></i>
                    Sélectionnez votre rôle
                </h4>
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="role-card" data-role="etudiant">
                            <div class="role-badge">Sélectionné</div>
                            <div class="role-icon student-icon">
                                <i class="bi bi-person-graduation"></i>
                            </div>
                            <h5 class="role-title">Étudiant</h5>
                            <p class="role-description">
                                Accédez à vos cours, notes, emploi du temps et effectuez vos paiements en ligne.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="role-card" data-role="enseignant">
                            <div class="role-badge">Sélectionné</div>
                            <div class="role-icon teacher-icon">
                                <i class="bi bi-person-workspace"></i>
                            </div>
                            <h5 class="role-title">Enseignant</h5>
                            <p class="role-description">
                                Gérez vos classes, créez des cours, évaluez les étudiants et suivez leurs progrès.
                            </p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="role-card" data-role="admin">
                            <div class="role-badge">Sélectionné</div>
                            <div class="role-icon admin-icon">
                                <i class="bi bi-gear-fill"></i>
                            </div>
                            <h5 class="role-title">Administration</h5>
                            <p class="role-description">
                                Administrez la plateforme, gérez les utilisateurs et supervisez les activités.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alert for role selection -->
            <div class="alert alert-info" id="roleAlert" style="display: none;">
                <i class="bi bi-info-circle me-2"></i>
                <span id="roleAlertText">Veuillez sélectionner un rôle pour continuer.</span>
            </div>

            <!-- Affichage des erreurs -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Registration Form -->
            <div class="form-section">
                <form method="POST" action="{{ route('register') }}" id="registrationForm">
                    @csrf
                    <input type="hidden" id="selectedRole" name="role" value="{{ old('role', 'etudiant') }}">
                    
                    <div class="row g-3">
                        <!-- Informations personnelles -->
                        <div class="col-12">
                            <h5 class="mb-3" style="color: #1e293b; font-weight: 600;">
                                <i class="bi bi-person-fill me-2"></i>
                                Informations personnelles
                            </h5>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="username" class="form-label">Nom complet *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" 
                                       class="form-control @error('username') is-invalid @enderror" 
                                       id="username" 
                                       name="username" 
                                       value="{{ old('username') }}" 
                                       required>
                            </div>
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       value="{{ old('email') }}" 
                                       required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Téléphone</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-telephone"></i>
                                </span>
                                <input type="tel" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" 
                                       name="phone" 
                                       value="{{ old('phone') }}">
                            </div>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12">
                            <label for="password" class="form-label">Mot de passe *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Le mot de passe doit contenir au moins 8 caractères</small>
                        </div>
                        
                        <div class="col-12">
                            <label for="password_confirmation" class="form-label">Confirmer le mot de passe *</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Champs spécifiques aux étudiants -->
                    <div class="additional-fields" id="etudiantFields">
                        <hr class="my-4">
                        <h5 class="mb-3" style="color: #1e293b; font-weight: 600;">
                            <i class="bi bi-book me-2"></i>
                            Informations académiques
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="major" class="form-label">Filière *</label>
                                <select class="form-control @error('major') is-invalid @enderror" id="major" name="major">
                                    <option value="">Sélectionnez une filière</option>
                                    <option value="informatique" {{ old('major') == 'informatique' ? 'selected' : '' }}>Informatique</option>
                                    <option value="mathematiques" {{ old('major') == 'mathematiques' ? 'selected' : '' }}>Mathématiques</option>
                                    <option value="physique" {{ old('major') == 'physique' ? 'selected' : '' }}>Physique</option>
                                    <option value="chimie" {{ old('major') == 'chimie' ? 'selected' : '' }}>Chimie</option>
                                    <option value="biologie" {{ old('major') == 'biologie' ? 'selected' : '' }}>Biologie</option>
                                    <option value="economie" {{ old('major') == 'economie' ? 'selected' : '' }}>Économie</option>
                                    <option value="gestion" {{ old('major') == 'gestion' ? 'selected' : '' }}>Gestion</option>
                                    <option value="droit" {{ old('major') == 'droit' ? 'selected' : '' }}>Droit</option>
                                    <option value="medecine" {{ old('major') == 'medecine' ? 'selected' : '' }}>Médecine</option>
                                    <option value="autre" {{ old('major') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('major')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="level" class="form-label">Niveau d'études *</label>
                                <select class="form-control @error('level') is-invalid @enderror" id="level" name="level">
                                    <option value="">Sélectionnez un niveau</option>
                                    <option value="licence1" {{ old('level') == 'licence1' ? 'selected' : '' }}>Licence 1</option>
                                    <option value="licence2" {{ old('level') == 'licence2' ? 'selected' : '' }}>Licence 2</option>
                                    <option value="licence3" {{ old('level') == 'licence3' ? 'selected' : '' }}>Licence 3</option>
                                    <option value="master1" {{ old('level') == 'master1' ? 'selected' : '' }}>Master 1</option>
                                    <option value="master2" {{ old('level') == 'master2' ? 'selected' : '' }}>Master 2</option>
                                    <option value="doctorat" {{ old('level') == 'doctorat' ? 'selected' : '' }}>Doctorat</option>
                                </select>
                                @error('level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Champs spécifiques aux enseignants -->
                    <div class="additional-fields" id="enseignantFields">
                        <hr class="my-4">
                        <h5 class="mb-3" style="color: #1e293b; font-weight: 600;">
                            <i class="bi bi-briefcase me-2"></i>
                            Informations professionnelles
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="department" class="form-label">Département *</label>
                                <select class="form-control @error('department') is-invalid @enderror" id="department" name="department">
                                    <option value="">Sélectionnez un département</option>
                                    <option value="informatique" {{ old('department') == 'informatique' ? 'selected' : '' }}>Informatique</option>
                                    <option value="mathematiques" {{ old('department') == 'mathematiques' ? 'selected' : '' }}>Mathématiques</option>
                                    <option value="sciences" {{ old('department') == 'sciences' ? 'selected' : '' }}>Sciences</option>
                                    <option value="economie" {{ old('department') == 'economie' ? 'selected' : '' }}>Économie et Gestion</option>
                                    <option value="droit" {{ old('department') == 'droit' ? 'selected' : '' }}>Droit</option>
                                    <option value="medecine" {{ old('department') == 'medecine' ? 'selected' : '' }}>Médecine</option>
                                    <option value="lettres" {{ old('department') == 'lettres' ? 'selected' : '' }}>Lettres et Langues</option>
                                    <option value="autre" {{ old('department') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="position" class="form-label">Poste *</label>
                                <select class="form-control @error('position') is-invalid @enderror" id="position" name="position">
                                    <option value="">Sélectionnez un poste</option>
                                    <option value="professeur" {{ old('position') == 'professeur' ? 'selected' : '' }}>Professeur</option>
                                    <option value="maitre_conference" {{ old('position') == 'maitre_conference' ? 'selected' : '' }}>Maître de conférences</option>
                                    <option value="charge_cours" {{ old('position') == 'charge_cours' ? 'selected' : '' }}>Chargé de cours</option>
                                    <option value="assistant" {{ old('position') == 'assistant' ? 'selected' : '' }}>Assistant</option>
                                    <option value="vacataire" {{ old('position') == 'vacataire' ? 'selected' : '' }}>Vacataire</option>
                                </select>
                                @error('position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="specialization" class="form-label">Spécialisation</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-mortarboard"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control @error('specialization') is-invalid @enderror" 
                                           id="specialization" 
                                           name="specialization" 
                                           value="{{ old('specialization') }}" 
                                           placeholder="Ex: Intelligence Artificielle">
                                </div>
                                @error('specialization')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Champs spécifiques à l'administration -->
                    <div class="additional-fields" id="adminFields">
                        <hr class="my-4">
                        <h5 class="mb-3" style="color: #1e293b; font-weight: 600;">
                            <i class="bi bi-building me-2"></i>
                            Informations administratives
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="admin_department" class="form-label">Service *</label>
                                <select class="form-control @error('admin_department') is-invalid @enderror" id="admin_department" name="admin_department">
                                    <option value="">Sélectionnez un service</option>
                                    <option value="scolarite" {{ old('admin_department') == 'scolarite' ? 'selected' : '' }}>Scolarité</option>
                                    <option value="finances" {{ old('admin_department') == 'finances' ? 'selected' : '' }}>Finances</option>
                                    <option value="rh" {{ old('admin_department') == 'rh' ? 'selected' : '' }}>Ressources Humaines</option>
                                    <option value="informatique" {{ old('admin_department') == 'informatique' ? 'selected' : '' }}>Informatique</option>
                                    <option value="bibliotheque" {{ old('admin_department') == 'bibliotheque' ? 'selected' : '' }}>Bibliothèque</option>
                                    <option value="maintenance" {{ old('admin_department') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="direction" {{ old('admin_department') == 'direction' ? 'selected' : '' }}>Direction</option>
                                    <option value="autre" {{ old('admin_department') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('admin_department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="admin_position" class="form-label">Fonction *</label>
                                <select class="form-control @error('admin_position') is-invalid @enderror" id="admin_position" name="admin_position">
                                    <option value="">Sélectionnez une fonction</option>
                                    <option value="directeur" {{ old('admin_position') == 'directeur' ? 'selected' : '' }}>Directeur</option>
                                    <option value="chef_service" {{ old('admin_position') == 'chef_service' ? 'selected' : '' }}>Chef de service</option>
                                    <option value="responsable" {{ old('admin_position') == 'responsable' ? 'selected' : '' }}>Responsable</option>
                                    <option value="secretaire" {{ old('admin_position') == 'secretaire' ? 'selected' : '' }}>Secrétaire</option>
                                    <option value="assistant" {{ old('admin_position') == 'assistant' ? 'selected' : '' }}>Assistant</option>
                                    <option value="technicien" {{ old('admin_position') == 'technicien' ? 'selected' : '' }}>Technicien</option>
                                    <option value="autre" {{ old('admin_position') == 'autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('admin_position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Conditions d'utilisation -->
                    <div class="mt-4">
                        <div class="form-check">
                            <input class="form-check-input @error('terms') is-invalid @enderror" 
                                   type="checkbox" 
                                   id="terms" 
                                   name="terms" 
                                   {{ old('terms') ? 'checked' : '' }} 
                                   required>
                            <label class="form-check-label" for="terms">
                                J'accepte les <a href="#" class="text-decoration-none">conditions d'utilisation</a> et la <a href="#" class="text-decoration-none">politique de confidentialité</a> *
                            </label>
                            @error('terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="newsletter" 
                                   name="newsletter" 
                                   {{ old('newsletter') ? 'checked' : '' }}>
                            <label class="form-check-label" for="newsletter">
                                Je souhaite recevoir les actualités et informations de GestEtud
                            </label>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary me-md-2">
                            <i class="bi bi-arrow-left me-2"></i>
                            Retour à la connexion
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bi bi-person-plus me-2"></i>
                            Créer mon compte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let selectedRole = "{{ old('role', 'etudiant') }}";
        
        // Sélection de rôle
        document.querySelectorAll('.role-card').forEach(card => {
            card.addEventListener('click', function() {
                // Retirer la sélection précédente
                document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
                
                // Ajouter la sélection à la carte cliquée
                this.classList.add('selected');
                
                // Récupérer le rôle sélectionné
                selectedRole = this.dataset.role;
                document.getElementById('selectedRole').value = selectedRole;
                
                // Masquer l'alerte
                document.getElementById('roleAlert').style.display = 'none';
                
                // Afficher les champs spécifiques
                showRoleSpecificFields(selectedRole);
            });
        });
        
        // Afficher les champs spécifiques au rôle
        function showRoleSpecificFields(role) {
            // Masquer tous les champs additionnels
            document.querySelectorAll('.additional-fields').forEach(field => {
                field.classList.remove('show');
            });
            
            // Afficher les champs du rôle sélectionné
            const fieldsToShow = document.getElementById(role + 'Fields');
            if (fieldsToShow) {
                setTimeout(() => {
                    fieldsToShow.classList.add('show');
                }, 100);
            }
        }
        
        // Basculer la visibilité du mot de passe
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
        
        // Initialiser avec le rôle par défaut ou ancien
        if (selectedRole) {
            const roleCard = document.querySelector(`[data-role="${selectedRole}"]`);
            if (roleCard) {
                roleCard.click();
            }
        }
    });
</script>
@endsection

