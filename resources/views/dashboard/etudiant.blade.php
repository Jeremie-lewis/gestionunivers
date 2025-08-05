<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config("app.name", "GestEtud") }} - Tableau de bord étudiant</title>
    
    <!-- Meta tags pour l'intégration JavaScript -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ Auth::id() }}">
    <meta name="student-id" content="{{ Auth::user()->student?->id ?? 'null' }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #2563eb;
            --light-blue: #3b82f6;
            --dark-blue: #1d4ed8;
            --accent-blue: #60a5fa;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --success-green: #10b981;
            --warning-orange: #f59e0b;
            --danger-red: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        .sidebar {
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .sidebar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary-blue);
            text-decoration: none;
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            margin: 0.25rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--text-gray);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background-color: var(--primary-blue);
            color: white;
        }

        .nav-link i {
            margin-right: 0.75rem;
            width: 20px;
        }

        .main-content {
            margin-left: 280px;
            padding: 2rem;
        }

        .top-bar {
            background: white;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-text {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .student-info {
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            color: white;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(37, 99, 235, 0.2);
        }

        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-2px);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.25rem;
            color: white;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        .card-description {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .recent-activities {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.85rem;
            color: var(--text-gray);
        }

        .payment-alert {
            background: linear-gradient(135deg, var(--warning-orange), #fbbf24);
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
        }

        .payment-alert h4 {
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .payment-alert p {
            margin-bottom: 1.5rem;
            opacity: 0.9;
        }

        .btn-pay {
            background: white;
            color: var(--warning-orange);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-pay:hover {
            background: #f9fafb;
            transform: translateY(-2px);
        }

        .locked-content {
            position: relative;
            opacity: 0.5;
            pointer-events: none;
        }

        .locked-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            z-index: 10;
        }

        .locked-message {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 300px;
        }

        .locked-icon {
            font-size: 3rem;
            color: var(--warning-orange);
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }

        .modal-payment {
            background: rgba(0, 0, 0, 0.5);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content-payment {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .kkiapay-container {
            text-align: center;
            padding: 2rem 0;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('home') }}" class="sidebar-brand">
                <i class="bi bi-mortarboard-fill me-2"></i>{{ config('GestEtud', 'GestEtud') }}
            </a>
        </div>
        
        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="bi bi-speedometer2"></i>
                    Tableau de bord
                </a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-person"></i>
                    Mon profil
                </a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-book"></i>
                    Mes cours
                </a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-graph-up"></i>
                    Notes et résultats
                </a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link">
                    <i class="bi bi-credit-card"></i>
                    Paiements
                </a>
            </div>
            <div class="nav-item mt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link w-100 border-0 text-start">
                        <i class="bi bi-box-arrow-right"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <div>
                <h1 class="welcome-text">Bonjour, {{ Auth::user()->username ?? 'Étudiant' }} !</h1>
                <p class="text-muted mb-0">Voici un aperçu de votre parcours académique</p>
            </div>
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->username ?? 'E', 0, 1)) }}
                </div>
                <div>
                    <div class="fw-semibold">{{ Auth::user()->username ?? 'Étudiant' }}</div>
                    <div class="text-muted small">{{ Auth::user()->email ?? 'email@example.com' }}</div>
                </div>
            </div>
        </div>

        @if(Auth::user()->etudiant)
        <!-- Informations étudiant -->
        <div class="student-info">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-person-badge me-2"></i>Informations étudiant</h5>
                    <p class="mb-1"><strong>Filière :</strong> {{ Auth::user()->etudiant->major ?? 'Non définie' }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Semestre actuel :</strong> {{ Auth::user()->etudiant->current_semester }}</p>
                    <p class="mb-1"><strong>Date d'inscription :</strong> {{ Auth::user()->etudiant->enrollment_date->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
        @endif

        

        <!-- Dashboard Cards -->
        <div class="dashboard-cards {{ Auth::user()->student && !Auth::user()->student->hasPaidInscription() ? 'locked-content' : '' }}">
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon" style="background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));">
                        <i class="bi bi-book"></i>
                    </div>
                    <div>
                        <div class="card-title">Cours actifs</div>
                    </div>
                </div>
                <div class="card-value">6</div>
                <div class="card-description">Cours en cours ce semestre</div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon" style="background: linear-gradient(135deg, var(--success-green), #34d399);">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div>
                        <div class="card-title">Moyenne générale</div>
                    </div>
                </div>
                <div class="card-value">15.2</div>
                <div class="card-description">Sur 20 points</div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon" style="background: linear-gradient(135deg, var(--warning-orange), #fbbf24);">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <div class="card-title">Présence</div>
                    </div>
                </div>
                <div class="card-value">92%</div>
                <div class="card-description">Taux de présence ce mois</div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon" style="background: linear-gradient(135deg, var(--danger-red), #f87171);">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div>
                        <div class="card-title">Devoirs en retard</div>
                    </div>
                </div>
                <div class="card-value">2</div>
                <div class="card-description">À rendre rapidement</div>
            </div>

            @if(Auth::user()->etudiant && !Auth::user()->etudiant->hasPaidInscription())
            <div class="locked-overlay">
                <div class="locked-message">
                    <div class="locked-icon">
                        <i class="bi bi-lock"></i>
                    </div>
                    <h5>Contenu verrouillé</h5>
                    <p class="text-muted">Effectuez votre paiement pour accéder à ces informations</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Recent Activities -->
        <div class="recent-activities {{ Auth::user()->etudiant && !Auth::user()->etudiant->hasPaidInscription() ? 'locked-content' : '' }}">
            <h3 class="mb-4">Activités récentes</h3>
            
            <div class="activity-item">
                <div class="activity-icon" style="background: var(--primary-blue);">
                    <i class="bi bi-book text-white"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">Nouveau cours ajouté : Mathématiques avancées</div>
                    <div class="activity-time">Il y a 2 heures</div>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-icon" style="background: var(--success-green);">
                    <i class="bi bi-check-circle text-white"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">Devoir rendu : Analyse littéraire</div>
                    <div class="activity-time">Hier à 14:30</div>
                </div>
            </div>

            <div class="activity-item">
                <div class="activity-icon" style="background: var(--warning-orange);">
                    <i class="bi bi-calendar text-white"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">Examen programmé : Physique quantique</div>
                    <div class="activity-time">Dans 3 jours</div>
                </div>
            </div>

            @if(Auth::user()->etudiant && !Auth::user()->etudiant->hasPaidInscription())
            <div class="locked-overlay">
                <div class="locked-message">
                    <div class="locked-icon">
                        <i class="bi bi-lock"></i>
                    </div>
                    <h5>Contenu verrouillé</h5>
                    <p class="text-muted">Effectuez votre paiement pour voir vos activités</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Modal de paiement Kkiapay -->
    <div id="paymentModal" class="modal-payment" style="display: none;">
        <div class="modal-content-payment">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Paiement des frais d'inscription</h4>
                <button type="button" class="btn-close" onclick="closePaymentModal()"></button>
            </div>
            
            <div class="kkiapay-container">
                <div class="mb-4">
                    <h5>Montant à payer : <span class="text-primary">{{ number_format(config('services.kkiapay.inscription_amount', 50000), 0, ',', ' ') }} FCFA</span></h5>
                    <p class="text-muted">Frais d'inscription pour l'année académique {{ Auth::user()->getCurrentAcademicYear() }}</p>
                </div>
                
                <!-- Container pour Kkiapay -->
                <div id="kkiapay-widget"></div>
                
                <div class="mt-4">
                    <button class="btn btn-secondary me-2" onclick="closePaymentModal()">Annuler</button>
                    <button class="btn btn-primary" onclick="initKkiapayPayment()">
                        <i class="bi bi-credit-card me-2"></i>Payer maintenant
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript personnalisé -->
    <script src="{{ asset('js/payment-integration.js') }}"></script>

    <script>
    // Configuration globale pour JavaScript
    window.kkiapayPublicKey = '{{ config("services.kkiapay.public_key") }}';
    window.paymentAmount = '{{ config("services.kkiapay.inscription_amount", 50000) }}';
    window.userId = {{ Auth::id() }};
    window.etudiantId = {{ Auth::user()->etudiant?->id ?? 'null' }};
    window.kkiapaySandbox = '{{ config("services.kkiapay.sandbox", true) ? 'true' : 'false' }}';

    // Vérifier le statut de paiement au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        @if(Auth::user()->etudiant && !Auth::user()->etudiant->hasPaidInscription())
            // Afficher automatiquement l'alerte de paiement après 3 secondes
            setTimeout(function() {
                if (confirm('Votre paiement est requis pour accéder au tableau de bord. Souhaitez-vous effectuer le paiement maintenant ?')) {
                    openPaymentModal();
                }
            }, 3000);
        @endif
    });
</script>

</body>
</html>

