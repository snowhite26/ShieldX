<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Admin\DashboardController     as AdminDashboard;
use App\Http\Controllers\Admin\UserController          as AdminUserController;
use App\Http\Controllers\Admin\NotificationController  as AdminNotificationController;
use App\Http\Controllers\Admin\PhishingReportController as AdminPhishingReport;
use App\Http\Controllers\Admin\ModuleController        as AdminModuleController;
use App\Http\Controllers\Admin\ResourceController      as AdminResourceController;
use App\Http\Controllers\Admin\AssignmentController    as AdminAssignmentController;
use App\Http\Controllers\Admin\QuizController          as AdminQuizController;
use App\Http\Controllers\Admin\PhishingCampaignController as AdminPhishingCampaign;
use App\Http\Controllers\Admin\ActivityLogController   as AdminActivityLog;
use App\Http\Controllers\Manager\DashboardController   as ManagerDashboard;
use App\Http\Controllers\Manager\ExportController      as ManagerExport;
use App\Http\Controllers\Employee\DashboardController  as EmployeeDashboard;
use App\Http\Controllers\Employee\ModuleController     as EmployeeModuleController;
use App\Http\Controllers\Employee\QuizAttemptController as EmployeeQuizAttempt;
use App\Http\Controllers\Employee\ProgressController   as EmployeeProgress;
use App\Http\Controllers\Phishing\TrackController      as PhishingTrack;
use Illuminate\Support\Facades\Route;

// ── Public phishing tracking (no auth) ────────────────────────────────────
Route::prefix('phishing/track')->name('phishing.')->group(function () {
    Route::get('/open/{token}',    [PhishingTrack::class, 'open'])->name('open');
    Route::get('/click/{token}',   [PhishingTrack::class, 'click'])->name('click');
    Route::post('/report/{token}', [PhishingTrack::class, 'report'])->name('report');
});
Route::get('/phishing/awareness/{token}', [PhishingTrack::class, 'awareness'])->name('phishing.awareness');

// ── Guest routes ───────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// ── Authenticated routes ───────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Root redirect to role dashboard
    Route::get('/', [AuthController::class, 'redirectToDashboard'])->name('home');

    // ── Admin ──────────────────────────────────────────────────────────────
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Users
        Route::resource('/users', AdminUserController::class)->except(['show']);
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Notifications
        Route::get('/notifications',  [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications', [AdminNotificationController::class, 'store'])->name('notifications.store');

        // Modules + nested resources/quiz/assignments
        Route::resource('/modules', AdminModuleController::class)->except(['show']);

        Route::post('/modules/{module}/resources',              [AdminResourceController::class, 'store'])->name('modules.resources.store');
        Route::delete('/modules/{module}/resources/{resource}', [AdminResourceController::class, 'destroy'])->name('modules.resources.destroy');
        Route::post('/modules/{module}/resources/reorder',      [AdminResourceController::class, 'reorder'])->name('modules.resources.reorder');

        Route::post('/modules/{module}/quiz',                      [AdminQuizController::class, 'store'])->name('modules.quiz.store');
        Route::put('/modules/{module}/quiz/{quiz}',                [AdminQuizController::class, 'update'])->name('modules.quiz.update');
        Route::delete('/modules/{module}/quiz/{quiz}',             [AdminQuizController::class, 'destroy'])->name('modules.quiz.destroy');
        Route::post('/modules/{module}/quiz/{quiz}/questions',     [AdminQuizController::class, 'storeQuestion'])->name('modules.quiz.questions.store');
        Route::put('/modules/{module}/quiz/{quiz}/questions/{question}',    [AdminQuizController::class, 'updateQuestion'])->name('modules.quiz.questions.update');
        Route::delete('/modules/{module}/quiz/{quiz}/questions/{question}', [AdminQuizController::class, 'destroyQuestion'])->name('modules.quiz.questions.destroy');

        Route::post('/modules/{module}/assignments',             [AdminAssignmentController::class, 'store'])->name('modules.assignments.store');
        Route::delete('/modules/{module}/assignments/{user}',    [AdminAssignmentController::class, 'destroy'])->name('modules.assignments.destroy');

        // Phishing campaigns
        Route::get('/phishing/campaigns',              [AdminPhishingCampaign::class, 'index'])->name('phishing.index');
        Route::get('/phishing/campaigns/create',       [AdminPhishingCampaign::class, 'create'])->name('phishing.create');
        Route::post('/phishing/campaigns',             [AdminPhishingCampaign::class, 'store'])->name('phishing.store');
        Route::post('/phishing/{campaign}/launch',     [AdminPhishingCampaign::class, 'launch'])->name('phishing.launch');
        Route::post('/phishing/{campaign}/complete',   [AdminPhishingCampaign::class, 'complete'])->name('phishing.complete');
        Route::delete('/phishing/{campaign}',          [AdminPhishingCampaign::class, 'destroy'])->name('phishing.destroy');
        Route::get('/phishing/{campaign}/report',      [AdminPhishingReport::class, 'show'])->name('phishing.report');

        // Activity logs
        Route::get('/activity-logs', [AdminActivityLog::class, 'index'])->name('activity-logs.index');
    });

    // ── Manager ────────────────────────────────────────────────────────────
    Route::prefix('manager')->name('manager.')->middleware('role:manager')->group(function () {
        Route::get('/dashboard', [ManagerDashboard::class, 'index'])->name('dashboard');
        Route::get('/export/csv', [ManagerExport::class, 'downloadCsv'])->name('export.csv');
        Route::get('/export/pdf', [ManagerExport::class, 'downloadPdf'])->name('export.pdf');
    });

    // ── Employee ───────────────────────────────────────────────────────────
    Route::prefix('employee')->name('employee.')->middleware('role:employee')->group(function () {
        Route::get('/dashboard', [EmployeeDashboard::class, 'index'])->name('dashboard');
        Route::get('/modules',   [EmployeeModuleController::class, 'index'])->name('modules');
        Route::get('/modules/{module}', [EmployeeModuleController::class, 'show'])->name('modules.show');

        // Quiz
        Route::get('/modules/{module}/quiz',    [EmployeeQuizAttempt::class, 'show'])->name('modules.quiz');
        Route::post('/modules/{module}/quiz',   [EmployeeQuizAttempt::class, 'store'])->name('modules.quiz.submit');
        Route::get('/modules/{module}/quiz/result', [EmployeeQuizAttempt::class, 'result'])->name('modules.quiz.result');

        // Resource progress tracking
        Route::post('/progress/resource/{resource}', [EmployeeProgress::class, 'markResource'])->name('progress.resource');
    });

    // ── Shared (all roles) ─────────────────────────────────────────────────
    Route::get('/profile',  [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');

    Route::patch('/notifications/read-all',            [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::get('/error-404', fn () => view('pages.errors.error-404', ['title' => '404']))->name('error-404');
});
