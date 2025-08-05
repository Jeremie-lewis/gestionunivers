@extends('layouts.app')

@section('title', 'Tableau de bord - Administrateur')

@section('content')
<style>
    :root {
        --primary-color: #7c3aed;
        --primary-dark: #6d28d9;
        --secondary-color: #64748b;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --light-bg: #f8fafc;
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        --border-radius: 12px;
    }

    * {
        font-family: 'Inter', sans-serif;
    }

    body {
        background: #f8fafc;
        min-height: 100vh;
    }

    .sidebar {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        min-height: 100vh;
        width: 280px;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 1000;
        transition: transform 0.3s ease;
    }

    .sidebar-header {
        padding: 2rem 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-brand {
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .sidebar-nav {
        padding: 1rem 0;
    }

    .nav-item {
        margin: 0.25rem 1rem;
    }

    .nav-link {
        color: rgba(255, 255, 255, 0.8);
        padding: 0.75rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
    }

    .nav-link:hover, .nav-link.active {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .main-content {
        margin-left: 280px;
        padding: 2rem;
        min-height: 100vh;
    }

    .header {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem 2rem;
        box-shadow: var(--card-shadow);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        box-shadow: var(--card-shadow);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        margin-bottom: 1rem;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        color: var(--secondary-color);
        font-size: 0.85rem;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .card {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .card-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }

    .card-body {
        padding: 1.5rem;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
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
        font-size: 1rem;
        color: white;
        flex-shrink: 0;
    }

    .activity-content h6 {
        margin: 0 0 0.25rem 0;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
    }

    .activity-content p {
        margin: 0 0 0.25rem 0;
        font-size: 0.8rem;
        color: var(--secondary-color);
    }

    .activity-time {
        font-size: 0.75rem;
        color: #9ca3af;
    }

    .task-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        border-left: 4px solid var(--primary-color);
    }

    .task-item.high-priority {
        border-left-color: var(--danger-color);
    }

    .task-item.medium-priority {
        border-left-color: var(--warning-color);
    }

    .task-item.low-priority {
        border-left-color: var(--success-color);
    }

    .task-content h6 {
        margin: 0 0 0.25rem 0;
        font-weight: 600;
        color: #1e293b;
    }

    .task-count {
        background: var(--primary-color);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .system-status {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
    }

    .status-item {
        text-align: center;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 8px;
    }

    .status-indicator {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin: 0 auto 0.5rem;
    }

    .status-operational {
        background: var(--success-color);
    }

    .status-warning {
        background: var(--warning-color);
    }

    .status-error {
        background: var(--danger-color);
    }

    .btn {
        border-radius: 8px;
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }

    .btn-purple {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }

    .btn-purple:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
        color: white;
        transform: translateY(-1px);
    }

    .recent-user {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .recent-user:last-child {
        border-bottom: none;
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .user-details h6 {
        margin: 0;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
    }

    .user-details small {
        color: var(--secondary-color);
        font-size: 0.75rem;
    }

    .role-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 500;
    }

    .role-student {
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
    }

    .role-teacher {
        background: rgba(5, 150, 105, 0.1);
        color: #059669;
    }

    .role-admin {
        background: rgba(124, 58, 237, 0.1);
        color: #7c3aed;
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

        .content-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('dashboard.admin') }}" class="sidebar-brand">
            <i class="bi bi-mortarboard-fill"></i>
            GestEtud
        </a>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="{{ route('dashboard.admin') }}" class="nav-link active">
                <i class="bi bi-house"></i>
                Tableau de bord
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.users') }}" class="nav-link">
                <i class="bi bi-people"></i>
                Utilisateurs
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.etudiant') }}" class="nav-link">
                <i class="bi bi-person-graduation"></i>
                Étudiants
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('admin.enseignant') }}" class="nav-link">
                <i class="bi bi-person-workspace"></i>
                Enseignants
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route ('admin.payment') }}" class="nav-link">
                <i class="bi bi-credit-card"></i>
                Paiements
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="bi bi-person"></i>
                Profil
            </a>
        </div>
        <div class="nav-item mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link" style="background: none; border: none; width: 100%; text-align: left;">
                    <i class="bi bi-box-arrow-right"></i>
                    Déconnexion
                </button>
            </form>
        </div>
    </nav>
</div>


<!-- Main Content -->
<div class="main-content">
    <!-- Header -->
    <div class="header">
        <div>
            <h1 style="margin: 0; color: #1e293b; font-weight: 700;">Administration</h1>
            <p style="margin: 0; color: var(--secondary-color);">Bienvenue, {{ $user->username }} !</p>
        </div>
        
        <div class="user-info">
            <div class="avatar">
                {{ $user->initials }}
            </div>
            <div>
                <div style="font-weight: 600; color: #1e293b;">{{ $user->username }}</div>
                <div style="font-size: 0.9rem; color: var(--secondary-color);">{{ $admin->admin_id }} - {{ $admin->position }}</div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--primary-color);">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Utilisateurs total</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: #2563eb;">
                <i class="bi bi-person-graduation"></i>
            </div>
            <div class="stat-value">{{ $stats['total_students'] }}</div>
            <div class="stat-label">Étudiants</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: #059669;">
                <i class="bi bi-person-workspace"></i>
            </div>
            <div class="stat-value">{{ $stats['total_teachers'] }}</div>
            <div class="stat-label">Enseignants</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--warning-color);">
                <i class="bi bi-credit-card"></i>
            </div>
            <div class="stat-value">{{ $stats['pending_payments'] }}</div>
            <div class="stat-label">Paiements en attente</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--success-color);">
                <i class="bi bi-person-plus"></i>
            </div>
            <div class="stat-value">{{ $stats['new_registrations_today'] }}</div>
            <div class="stat-label">Inscriptions aujourd'hui</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--danger-color);">
                <i class="bi bi-activity"></i>
            </div>
            <div class="stat-value">{{ $stats['active_sessions'] }}</div>
            <div class="stat-label">Sessions actives</div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Activités récentes</h5>
                <a href="#" class="btn btn-purple btn-sm">Voir tout</a>
            </div>
            <div class="card-body">
                @foreach($recent_activities as $activity)
                <div class="activity-item">
                    
                    <div class="activity-content">
                        <h6>{{ $activity['title'] }}</h6>
                        <p>{{ $activity['description'] }}</p>
                        <div class="activity-time">{{ $activity['date']->diffForHumans() }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Pending Tasks -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Tâches en attente</h5>
            </div>
            <div class="card-body">
                @foreach($pending_tasks as $task)
                <div class="task-item {{ $task['priority'] }}-priority">
                    <div class="task-content">
                        <h6>{{ $task['title'] }}</h6>
                    </div>
                    <div class="task-count">{{ $task['count'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">État du système</h5>
            <span class="badge bg-success">Opérationnel</span>
        </div>
        <div class="card-body">
            <div class="system-status">
                @foreach($system_status as $service => $status)
                <div class="status-item">
                    <div class="status-indicator status-{{ $status }}"></div>
                    <h6 style="margin: 0; font-size: 0.9rem; color: #1e293b;">
                        @switch($service)
                            @case('database')
                                Base de données
                                @break
                            @case('payment_gateway')
                                Passerelle de paiement
                                @break
                            @case('email_service')
                                Service email
                                @break
                            @case('backup_system')
                                Système de sauvegarde
                                @break
                            @default
                                {{ ucfirst($service) }}
                        @endswitch
                    </h6>
                    <small style="color: var(--secondary-color);">
                        {{ $status == 'operational' ? 'Opérationnel' : 'Problème' }}
                    </small>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Registrations -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title">Inscriptions récentes</h5>
            <a href="{{ route('admin.users') }}" class="btn btn-purple btn-sm">Gérer les utilisateurs</a>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($recent_registrations as $user)
                <div class="col-md-6">
                    <div class="recent-user">
                        <div class="user-avatar">
                            {{ $user->initials }}
                        </div>
                        <div class="user-details">
                            <h6>{{ $user->username }}</h6>
                            <small>{{ $user->email }}</small>
                        </div>
                        <div class="ms-auto">
                            <span class="role-badge role-{{ $user->role }}">
                                @switch($user->role)
                                    @case('etudiant')
                                        Étudiant
                                        @break
                                    @case('enseignant')
                                        Enseignant
                                        @break
                                    @case('admin')
                                        Admin
                                        @break
                                    @default
                                        {{ ucfirst($user->role) }}
                                @endswitch
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title">Actions rapides</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <a href="#" class="btn btn-outline-primary w-100">
                        <i class="bi bi-person-plus me-2"></i>
                        Nouvel utilisateur
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('admin.payment')}}" class="btn btn-outline-warning w-100">
                        <i class="bi bi-credit-card me-2"></i>
                        Vérifier paiements
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Mobile sidebar toggle
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('show');
    }

    // Add mobile menu button for small screens
    if (window.innerWidth <= 768) {
        const header = document.querySelector('.header');
        const menuBtn = document.createElement('button');
        menuBtn.innerHTML = '<i class="bi bi-list"></i>';
        menuBtn.className = 'btn btn-outline-secondary';
        menuBtn.onclick = toggleSidebar;
        header.insertBefore(menuBtn, header.firstChild);
    }

    // Auto-update stats (simulation)
    setInterval(() => {
        // Ici vous pouvez ajouter du code pour mettre à jour les statistiques en temps réel
        console.log('Updating admin stats...');
    }, 30000); // Toutes les 30 secondes

    // Real-time notifications (simulation)
    function checkNotifications() {
        // Simulation d'une vérification des notifications
        console.log('Checking for new notifications...');
    }

    setInterval(checkNotifications, 60000); // Toutes les minutes
</script>

<style>
    .btn-outline-purple {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .btn-outline-purple:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }
</style>
@endsection

