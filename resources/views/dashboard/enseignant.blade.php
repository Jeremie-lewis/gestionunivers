@extends('layouts.app')

@section('title', 'Tableau de bord - Enseignant')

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
        background: linear-gradient(135deg, #059669, #047857);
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
        background: #059669;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.2rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-bottom: 1rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: var(--secondary-color);
        font-size: 0.9rem;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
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

    .course-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .course-item:last-child {
        border-bottom: none;
    }

    .course-info h6 {
        margin: 0 0 0.25rem 0;
        font-weight: 600;
        color: #1e293b;
    }

    .course-info small {
        color: var(--secondary-color);
    }

    .progress-bar {
        width: 100px;
        height: 8px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: #059669;
        transition: width 0.3s ease;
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

    .btn {
        border-radius: 8px;
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }

    .btn-success {
        background: #059669;
        border-color: #059669;
    }

    .btn-success:hover {
        background: #047857;
        border-color: #047857;
        transform: translateY(-1px);
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
    }

    .class-schedule-item {
        background: #f8fafc;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1rem;
        border-left: 4px solid #059669;
    }

    .class-schedule-item h6 {
        margin: 0 0 0.5rem 0;
        color: #1e293b;
        font-weight: 600;
    }

    .class-schedule-item p {
        margin: 0;
        color: var(--secondary-color);
        font-size: 0.9rem;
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
            grid-template-columns: 1fr;
        }
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('dashboard.enseignant') }}" class="sidebar-brand">
            <i class="bi bi-mortarboard-fill"></i>
            GestEtud
        </a>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-item">
            <a href="{{ route('dashboard.enseignant') }}" class="nav-link active">
                <i class="bi bi-house"></i>
                Tableau de bord
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('teacher.courses') }}" class="nav-link">
                <i class="bi bi-book"></i>
                Mes cours
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('teacher.students') }}" class="nav-link">
                <i class="bi bi-people"></i>
                Étudiants
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('teacher.grades') }}" class="nav-link">
                <i class="bi bi-award"></i>
                Notes
            </a>
        </div>
        <div class="nav-item">
            <a href="#" class="nav-link">
                <i class="bi bi-calendar3"></i>
                Planning
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('profile') }}" class="nav-link">
                <i class="bi bi-person"></i>
                Profil
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('settings') }}" class="nav-link">
                <i class="bi bi-gear"></i>
                Paramètres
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
            <h1 style="margin: 0; color: #1e293b; font-weight: 700;">Tableau de bord</h1>
            <p style="margin: 0; color: var(--secondary-color);">Bienvenue, {{ $user->username }} !</p>
        </div>
        
        <div class="user-info">
            <div class="avatar">
                {{ $user->initials }}
            </div>
            <div>
                <div style="font-weight: 600; color: #1e293b;">{{ $user->username }}</div>
                <div style="font-size: 0.9rem; color: var(--secondary-color);">{{ $enseignant->enseignant_id }} - {{ $enseignant->position }}</div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: #059669;">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-value">{{ $stats['total_students'] }}</div>
            <div class="stat-label">Étudiants total</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--primary-color);">
                <i class="bi bi-book"></i>
            </div>
            <div class="stat-value">{{ $stats['courses_taught'] }}</div>
            <div class="stat-label">Cours enseignés</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--warning-color);">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <div class="stat-value">{{ $stats['assignments_to_grade'] }}</div>
            <div class="stat-label">Devoirs à corriger</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--success-color);">
                <i class="bi bi-graph-up"></i>
            </div>
            <div class="stat-value">{{ $stats['average_class_performance'] }}/20</div>
            <div class="stat-label">Moyenne de classe</div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Courses Management -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Mes cours</h5>
                <a href="{{ route('teacher.courses') }}" class="btn btn-success btn-sm">Gérer les cours</a>
            </div>
            <div class="card-body">
                @foreach($courses as $course)
                <div class="course-item">
                    <div class="course-info">
                        <h6>{{ $course['name'] }}</h6>
                        <small>{{ $course['level'] }} - {{ $course['students'] }} étudiants</small>
                    </div>
                    <div>
                        <div class="progress-bar">
                            
                        </div>
                        <small style="color: var(--secondary-color);">{{ $course['completion'] }}%</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Activités récentes</h5>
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
    </div>

    <!-- Upcoming Classes -->
    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title">Prochains cours</h5>
            <a href="#" class="btn btn-success btn-sm">Voir planning complet</a>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($upcoming_classes as $class)
                <div class="col-md-6">
                    <div class="class-schedule-item">
                        <h6>{{ $class['course'] }}</h6>
                        <p><strong>Classe :</strong> {{ $class['class'] }}</p>
                        <p><strong>Date :</strong> {{ $class['date']->format('d/m/Y') }} à {{ $class['time'] }}</p>
                        <p><strong>Lieu :</strong> {{ $class['location'] }}</p>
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
                <div class="col-md-3 mb-3">
                    <a href="{{ route('teacher.course.create') }}" class="btn btn-outline-success w-100">
                        <i class="bi bi-plus-circle me-2"></i>
                        Nouveau cours
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="{{ route('teacher.grades') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-award me-2"></i>
                        Saisir notes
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
        console.log('Updating teacher stats...');
    }, 30000); // Toutes les 30 secondes
</script>
@endsection

