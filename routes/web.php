<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KkiapayWebhookController;
use App\Http\Controllers\PaymentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes d'authentification
Route::group(['prefix' => 'auth'], function () {
    // Affichage des formulaires
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    
    // Traitement des formulaires
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'create'])->name('register.submit');
    
    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Routes protégées par authentification
Route::group(['middleware' => 'auth'], function () {
    
    // Tableau de bord principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Tableaux de bord spécifiques par rôle
    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/etudiant', [DashboardController::class, 'studentDashboard'])->name('dashboard.etudiant');
        Route::get('/enseignant', [DashboardController::class, 'teacherDashboard'])->name('dashboard.enseignant');
        Route::get('/admin', [DashboardController::class, 'adminDashboard'])->name('dashboard.admin');
    });
    
    // Profil utilisateur
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/', [DashboardController::class, 'profile'])->name('profile');
        Route::put('/', [DashboardController::class, 'updateProfile'])->name('profile.update');
    });
    
    // Paramètres
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    
    // API pour les statistiques (AJAX)
    Route::get('/api/stats', [DashboardController::class, 'getStats'])->name('api.stats');
});

// Routes spécifiques aux étudiants
Route::group(['middleware' => ['auth', 'role:student'], 'prefix' => 'student'], function () {
    
    // Paiements
    Route::group(['prefix' => 'payment'], function () {
        Route::get('/', [PaymentController::class, 'index'])->name('student.payment.index');
        Route::post('/initiate', [PaymentController::class, 'initiate'])->name('student.payment.initiate');
        Route::get('/verify/{transactionId}', [PaymentController::class, 'verify'])->name('student.payment.verify');
        Route::get('/history', [PaymentController::class, 'history'])->name('student.payment.history');
    });
    
    // Cours et notes
    Route::group(['prefix' => 'courses'], function () {
        Route::get('/', 'StudentController@courses')->name('student.courses');
        Route::get('/{id}', 'StudentController@courseDetail')->name('student.course.detail');
    });
    
    // Emploi du temps
    Route::get('/schedule', 'StudentController@schedule')->name('student.schedule');
    
    // Notes
    Route::get('/grades', 'StudentController@grades')->name('student.grades');

    // Présence / Attendance
    Route::get('/attendance', 'StudentController@attendance')->name('student.attendance');
    
    
});

// Routes spécifiques aux enseignants
Route::group(['middleware' => ['auth', 'role:teacher'], 'prefix' => 'teacher'], function () {
    
    // Gestion des cours
    Route::group(['prefix' => 'courses'], function () {
        Route::get('/', 'TeacherController@courses')->name('teacher.courses');
        Route::get('/create', 'TeacherController@createCourse')->name('teacher.course.create');
        Route::post('/', 'TeacherController@storeCourse')->name('teacher.course.store');
        Route::get('/{id}', 'TeacherController@courseDetail')->name('teacher.course.detail');
        Route::put('/{id}', 'TeacherController@updateCourse')->name('teacher.course.update');
        Route::delete('/{id}', 'TeacherController@deleteCourse')->name('teacher.course.delete');
    });
    
    // Gestion des étudiants
    Route::group(['prefix' => 'students'], function () {
        Route::get('/', 'TeacherController@students')->name('teacher.students');
        Route::get('/{id}', 'TeacherController@studentDetail')->name('teacher.student.detail');
    });
    
    // Gestion des notes
    Route::group(['prefix' => 'grades'], function () {
        Route::get('/', 'TeacherController@grades')->name('teacher.grades');
        Route::post('/', 'TeacherController@storeGrade')->name('teacher.grade.store');
        Route::put('/{id}', 'TeacherController@updateGrade')->name('teacher.grade.update');
    });
    
});

// Routes spécifiques aux administrateurs4

    // Gestion des utilisateurs
   Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
   Route::get('/admin/payment', [AdminController::class, 'payments'])->name('admin.payment');
   Route::get('/admin/etudiant', [AdminController::class, 'etudiant'])->name('admin.etudiant');
   Route::get('/admin/enseignant', [AdminController::class, 'enseignant'])->name('admin.enseignant');




// Routes pour les webhooks Kkiapay
Route::post('/webhook/kkiapay', [KkiapayWebhookController::class, 'handle']);

// Routes API pour AJAX
Route::group(['prefix' => 'api', 'middleware' => 'auth'], function () {
    
    // Notifications
    Route::get('/notifications', 'NotificationController@index')->name('api.notifications');
    Route::post('/notifications/{id}/mark-read', 'NotificationController@markAsRead')->name('api.notifications.mark-read');
    
    // Recherche
    Route::get('/search/users', 'SearchController@users')->name('api.search.users');
    Route::get('/search/courses', 'SearchController@courses')->name('api.search.courses');
    
    // Données en temps réel
    Route::get('/realtime/stats', [DashboardController::class, 'getStats'])->name('api.realtime.stats');
    Route::get('/realtime/activities', 'ActivityController@recent')->name('api.realtime.activities');
});



// Redirection des anciennes routes
Route::redirect('/home', '/dashboard', 301);
Route::redirect('/login', '/auth/login', 301);
Route::redirect('/register', '/auth/register', 301);


