<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeMasterlistController;
use App\Http\Controllers\MasterfileController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PreEmploymentController;
use App\Http\Controllers\ProbationaryController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// =============== AUTH ===============
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// =============== PROTECTED ===============
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Module 1: Applicants
    Route::prefix('applicants')->name('applicants.')->group(function () {
        Route::get('/', [ApplicantController::class, 'index'])->name('index');
        Route::post('/', [ApplicantController::class, 'store'])->name('store');
        Route::get('export', [ApplicantController::class, 'export'])->name('export');
        Route::get('export-pdf', [ApplicantController::class, 'exportPdf'])->name('export-pdf');
        Route::get('{id}', [ApplicantController::class, 'show'])->name('show');
        Route::put('{id}', [ApplicantController::class, 'update'])->name('update');
        Route::delete('{id}', [ApplicantController::class, 'destroy'])->name('destroy');
    });

    // Module 2: Pre-Employment
    Route::prefix('pre-employment')->name('pre-employment.')->group(function () {
        Route::get('/', [PreEmploymentController::class, 'index'])->name('index');
        Route::get('export', [PreEmploymentController::class, 'export'])->name('export');
        Route::get('export-pdf', [PreEmploymentController::class, 'exportPdf'])->name('export-pdf');
        Route::put('requirement/{id}', [PreEmploymentController::class, 'update'])->name('update');
        Route::get('{employeeId}', [PreEmploymentController::class, 'show'])->name('show');
        Route::get('{employeeId}/edit', [PreEmploymentController::class, 'edit'])->name('edit');
        Route::get('{employeeId}/export-excel', [PreEmploymentController::class, 'exportEmployee'])->name('export-employee');
        Route::get('{employeeId}/export-pdf', [PreEmploymentController::class, 'exportEmployeePdf'])->name('export-employee-pdf');
    });

    // Module 3: Training
    Route::prefix('training')->name('training.')->group(function () {
        Route::get('/', [TrainingController::class, 'index'])->name('index');
        Route::post('/', [TrainingController::class, 'store'])->name('store');
        Route::get('export', [TrainingController::class, 'export'])->name('export');
        Route::get('export-pdf', [TrainingController::class, 'exportPdf'])->name('export-pdf');
        Route::get('{id}', [TrainingController::class, 'show'])->name('show');
        Route::put('{id}', [TrainingController::class, 'update'])->name('update');
        Route::delete('{id}', [TrainingController::class, 'destroy'])->name('destroy');
    });

    // Module 4: Onboarding
    Route::prefix('onboarding')->name('onboarding.')->group(function () {
        Route::get('/', [OnboardingController::class, 'index'])->name('index');
        Route::get('export', [OnboardingController::class, 'export'])->name('export');
        Route::get('export-pdf', [OnboardingController::class, 'exportPdf'])->name('export-pdf');
        Route::put('task/{id}', [OnboardingController::class, 'update'])->name('update');
        Route::get('{employeeId}', [OnboardingController::class, 'show'])->name('show');
        Route::get('{employeeId}/edit', [OnboardingController::class, 'edit'])->name('edit');
        Route::get('{employeeId}/export-excel', [OnboardingController::class, 'exportEmployee'])->name('export-employee');
        Route::get('{employeeId}/export-pdf', [OnboardingController::class, 'exportEmployeePdf'])->name('export-employee-pdf');
    });

    // Module 5: Employee Masterlist
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/', [EmployeeMasterlistController::class, 'index'])->name('index');
        Route::get('export', [EmployeeMasterlistController::class, 'export'])->name('export');
        Route::get('export-pdf', [EmployeeMasterlistController::class, 'exportPdf'])->name('export-pdf');
        Route::get('{id}', [EmployeeMasterlistController::class, 'show'])->name('show');
        Route::put('{id}', [EmployeeMasterlistController::class, 'update'])->name('update');
    });

    // Module 6: Probationary
    Route::prefix('probationary')->name('probationary.')->group(function () {
        Route::get('/', [ProbationaryController::class, 'index'])->name('index');
        Route::get('export', [ProbationaryController::class, 'export'])->name('export');
        Route::get('export-pdf', [ProbationaryController::class, 'exportPdf'])->name('export-pdf');
        Route::get('{id}', [ProbationaryController::class, 'show'])->name('show');
        Route::put('{id}', [ProbationaryController::class, 'update'])->name('update');
    });

    // Module 7: Masterfile
    Route::prefix('masterfile')->name('masterfile.')->group(function () {
        // Departments
        Route::get('departments', [MasterfileController::class, 'departments'])->name('departments');
        Route::post('departments', [MasterfileController::class, 'storeDepartment'])->name('departments.store');
        Route::put('departments/{id}', [MasterfileController::class, 'updateDepartment'])->name('departments.update');
        Route::delete('departments/{id}', [MasterfileController::class, 'destroyDepartment'])->name('departments.destroy');

        // Positions
        Route::get('positions', [MasterfileController::class, 'positions'])->name('positions');
        Route::post('positions', [MasterfileController::class, 'storePosition'])->name('positions.store');
        Route::put('positions/{id}', [MasterfileController::class, 'updatePosition'])->name('positions.update');
        Route::delete('positions/{id}', [MasterfileController::class, 'destroyPosition'])->name('positions.destroy');

        // Statuses
        Route::get('statuses', [MasterfileController::class, 'statuses'])->name('statuses');
        Route::post('statuses', [MasterfileController::class, 'storeStatus'])->name('statuses.store');
        Route::put('statuses/{id}', [MasterfileController::class, 'updateStatus'])->name('statuses.update');
        Route::delete('statuses/{id}', [MasterfileController::class, 'destroyStatus'])->name('statuses.destroy');

        // Application Statuses
        Route::get('application-statuses', [MasterfileController::class, 'applicationStatuses'])->name('application-statuses');
        Route::post('application-statuses', [MasterfileController::class, 'storeApplicationStatus'])->name('application-statuses.store');
        Route::put('application-statuses/{id}', [MasterfileController::class, 'updateApplicationStatus'])->name('application-statuses.update');
        Route::delete('application-statuses/{id}', [MasterfileController::class, 'destroyApplicationStatus'])->name('application-statuses.destroy');

        // Employment Statuses
        Route::get('employment-statuses', [MasterfileController::class, 'employmentStatuses'])->name('employment-statuses');
        Route::post('employment-statuses', [MasterfileController::class, 'storeEmploymentStatus'])->name('employment-statuses.store');
        Route::put('employment-statuses/{id}', [MasterfileController::class, 'updateEmploymentStatus'])->name('employment-statuses.update');
        Route::delete('employment-statuses/{id}', [MasterfileController::class, 'destroyEmploymentStatus'])->name('employment-statuses.destroy');

        // Onboarding Tasks
        Route::get('onboarding-tasks', [MasterfileController::class, 'onboardingTasks'])->name('onboarding-tasks');
        Route::post('onboarding-tasks', [MasterfileController::class, 'storeOnboardingTask'])->name('onboarding-tasks.store');
        Route::put('onboarding-tasks/{id}', [MasterfileController::class, 'updateOnboardingTask'])->name('onboarding-tasks.update');
        Route::delete('onboarding-tasks/{id}', [MasterfileController::class, 'destroyOnboardingTask'])->name('onboarding-tasks.destroy');

        // Onboarding Statuses
        Route::get('onboarding-statuses', [MasterfileController::class, 'onboardingStatuses'])->name('onboarding-statuses');
        Route::post('onboarding-statuses', [MasterfileController::class, 'storeOnboardingStatus'])->name('onboarding-statuses.store');
        Route::put('onboarding-statuses/{id}', [MasterfileController::class, 'updateOnboardingStatus'])->name('onboarding-statuses.update');
        Route::delete('onboarding-statuses/{id}', [MasterfileController::class, 'destroyOnboardingStatus'])->name('onboarding-statuses.destroy');

        // Requirements
        Route::get('requirements', [MasterfileController::class, 'requirements'])->name('requirements');
        Route::post('requirements', [MasterfileController::class, 'storeRequirement'])->name('requirements.store');
        Route::put('requirements/{id}', [MasterfileController::class, 'updateRequirement'])->name('requirements.update');
        Route::delete('requirements/{id}', [MasterfileController::class, 'destroyRequirement'])->name('requirements.destroy');
    });

    // Module 8: Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::post('change-password', [UserController::class, 'changePassword'])->name('change-password');
        Route::get('{id}', [UserController::class, 'show'])->name('show');
        Route::put('{id}', [UserController::class, 'update'])->name('update');
        Route::delete('{id}', [UserController::class, 'destroy'])->name('destroy');
    });
});
