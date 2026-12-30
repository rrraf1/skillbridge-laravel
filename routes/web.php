<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMasterDataController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\CompanyJobVacancyController;
use App\Http\Controllers\StudentJobPortalController;
use App\Http\Controllers\CompanyApplicantController;
use App\Http\Controllers\TracerStudyController;
use App\Http\Controllers\SchoolTracerDashboardController;
use App\Http\Controllers\GlobalSearchController;


Route::get('/', fn () => view('landing'))->name('landing');
Route::get('/search', [GlobalSearchController::class, 'index'])
    ->middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->name('search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'activity.log', 'ensure.role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::prefix('users')->name('users.')->controller(AdminUserController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{user}/edit', 'edit')->name('edit');
            Route::put('/{user}', 'update')->name('update');
            Route::delete('/{user}', 'destroy')->name('destroy');
        });

        Route::prefix('roles')->name('roles.')->controller(AdminRoleController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/{role}', 'update')->name('update');
        });

        Route::prefix('master')->name('master.')->controller(AdminMasterDataController::class)->group(function () {
            Route::get('/', 'index')->name('index');

            Route::get('/modules/create', 'createModule')->name('modules.create');
            Route::post('/modules', 'storeModule')->name('modules.store');
            Route::get('/modules/{module}/edit', 'editModule')->name('modules.edit');
            Route::put('/modules/{module}', 'updateModule')->name('modules.update');
            Route::delete('/modules/{module}', 'destroyModule')->name('modules.destroy');

            Route::get('/badges/create', 'createBadge')->name('badges.create');
            Route::post('/badges', 'storeBadge')->name('badges.store');
            Route::get('/badges/{badge}/edit', 'editBadge')->name('badges.edit');
            Route::put('/badges/{badge}', 'updateBadge')->name('badges.update');
            Route::delete('/badges/{badge}', 'destroyBadge')->name('badges.destroy');
        });
    });

Route::middleware(['auth', 'activity.log'])
    ->prefix('exports')
    ->name('exports.')
    ->controller(ExportController::class)
    ->group(function () {
        Route::get('/tracer/{format}', 'tracer')
            ->middleware('ensure.role:school,admin')
            ->whereIn('format', ['csv', 'pdf'])
            ->name('tracer');

        Route::get('/vacancies/{format}', 'vacancies')
            ->middleware('ensure.role:company,admin')
            ->whereIn('format', ['csv', 'pdf'])
            ->name('vacancies');

        Route::get('/applications/{format}', 'applications')
            ->middleware('ensure.role:company,admin')
            ->whereIn('format', ['csv', 'pdf'])
            ->name('applications');

        Route::get('/admin-report/{format}', 'adminReport')
            ->middleware('ensure.role:admin')
            ->whereIn('format', ['csv', 'pdf'])
            ->name('admin-report');
    });

Route::middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->prefix('tracer')
    ->name('tracer.')
    ->controller(TracerStudyController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
    });

Route::middleware(['auth', 'activity.log', 'ensure.role:school', 'profile.completed'])
    ->prefix('school/tracer')
    ->name('school.tracer.')
    ->controller(SchoolTracerDashboardController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });

Route::middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->prefix('jobs')
    ->name('jobs.')
    ->controller(StudentJobPortalController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/applications', 'applications')->name('applications.index');
        Route::get('/{jobVacancy}', 'show')->name('show');
        Route::post('/{jobVacancy}/applications', 'apply')->name('applications.apply');
        Route::delete('/applications/{jobApplication}', 'withdraw')->name('applications.withdraw');
    });

Route::middleware(['auth', 'activity.log', 'ensure.role:company', 'profile.completed'])
    ->prefix('company/jobs')
    ->name('company.jobs.')
    ->controller(CompanyJobVacancyController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{jobVacancy}', 'show')->name('show');
        Route::get('/{jobVacancy}/applicants', [CompanyApplicantController::class, 'index'])->name('applicants.index');
        Route::get('/{jobVacancy}/edit', 'edit')->name('edit');
        Route::put('/{jobVacancy}', 'update')->name('update');
        Route::patch('/{jobVacancy}/status', 'toggleStatus')->name('status');
        Route::delete('/{jobVacancy}', 'destroy')->name('destroy');
    });

Route::middleware(['auth', 'activity.log', 'ensure.role:company', 'profile.completed'])
    ->prefix('company/applications')
    ->name('company.applications.')
    ->controller(CompanyApplicantController::class)
    ->group(function () {
        Route::get('/{jobApplication}', 'show')->name('show');
        Route::patch('/{jobApplication}', 'update')->name('update');
    });

Route::middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->prefix('assessment')->name('assessment.')->group(function () {
        Route::get('/', [AssessmentController::class, 'index'])->name('index');
        Route::post('/{assessment:slug}/start', [AssessmentController::class, 'start'])->name('start');
        Route::get('/attempt/{attempt}', [AssessmentController::class, 'show'])->name('show');
        Route::post('/attempt/{attempt}', [AssessmentController::class, 'submit'])->name('submit');
        Route::get('/attempt/{attempt}/report', [AssessmentController::class, 'report'])->name('report');
    });

    Route::middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->prefix('learning')
    ->name('learning.')
    ->group(function () {
        Route::get('/', [LearningController::class, 'index'])->name('index');
        Route::get('/activities', [LearningController::class, 'activities'])->name('activities');
        Route::get('/modules/{module:slug}', [LearningController::class, 'showModule'])->name('modules.show');
        Route::get('/modules/{module:slug}/quiz', [LearningController::class, 'quiz'])->name('modules.quiz');
        Route::post('/modules/{module:slug}/quiz', [LearningController::class, 'submitQuiz'])->name('modules.quiz.submit');
        Route::get('/missions/{mission}', [LearningController::class, 'showMission'])->name('missions.show');
        Route::post('/missions/{mission}/complete', [LearningController::class, 'completeMission'])->name('missions.complete');
    });

    Route::middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->prefix('interview')
    ->name('interview.')
    ->group(function () {
        Route::get('/', [InterviewController::class, 'index'])->name('index');
        Route::post('/start', [InterviewController::class, 'start'])->name('start');
        Route::get('/{session}', [InterviewController::class, 'show'])->name('show');
        Route::post('/{session}', [InterviewController::class, 'submit'])->name('submit');
        Route::get('/{session}/result', [InterviewController::class, 'result'])->name('result');
    });
    Route::middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->prefix('portfolio')
    ->name('portfolio.')
    ->group(function () {
        Route::get('/', [PortfolioController::class, 'index'])->name('index');
        Route::get('/create', [PortfolioController::class, 'create'])->name('create');
        Route::post('/', [PortfolioController::class, 'store'])->name('store');
        Route::get('/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('edit');
        Route::put('/{portfolio}', [PortfolioController::class, 'update'])->name('update');
        Route::delete('/{portfolio}/image', [PortfolioController::class, 'destroyImage'])->name('image.destroy');
        Route::delete('/{portfolio}', [PortfolioController::class, 'destroy'])->name('destroy');
    });
    
    Route::middleware(['auth', 'activity.log', 'ensure.role:student', 'profile.completed'])
    ->prefix('resume')
    ->name('resume.')
    ->group(function () {
        Route::get('/', [ResumeController::class, 'index'])->name('index');
        Route::put('/', [ResumeController::class, 'save'])->name('save');
        Route::get('/print', [ResumeController::class, 'print'])->name('print');
    });

Route::middleware(['auth', 'activity.log'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

    Route::put('/profile/student', [ProfileController::class, 'updateStudent'])
        ->middleware('ensure.role:student')
        ->name('profile.student.update');

    Route::put('/profile/school', [ProfileController::class, 'updateSchool'])
        ->middleware('ensure.role:school')
        ->name('profile.school.update');

    Route::put('/profile/company', [ProfileController::class, 'updateCompany'])
        ->middleware('ensure.role:company')
        ->name('profile.company.update');
});
