<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CollegeController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GapDetailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin', [AdminController::class, 'index'])->middleware('role:system_admin,college_admin')->name('admin.index');
    Route::post('/admin/setup/colleges', [AdminController::class, 'storeCollege'])->middleware('role:system_admin')->name('admin.setup.colleges.store');
    Route::post('/admin/setup/departments', [AdminController::class, 'storeDepartment'])->middleware('role:system_admin,college_admin')->name('admin.setup.departments.store');
    Route::post('/admin/setup/programs', [AdminController::class, 'storeProgram'])->middleware('role:system_admin,college_admin')->name('admin.setup.programs.store');
    Route::post('/admin/setup/users', [AdminController::class, 'storeUser'])->middleware('role:system_admin,college_admin')->name('admin.setup.users.store');

    Route::prefix('admin')->name('admin.')->middleware('role:graduate_voc_director')->group(function () {
        Route::resource('colleges', CollegeController::class)->except(['show', 'destroy']);
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::resource('programs', ProgramController::class)->except(['show', 'destroy']);
    });

    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/assessments/create', [AssessmentController::class, 'create'])->name('assessments.create');
    Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');

    Route::middleware('assessment.scope')->group(function () {
        Route::get('/assessments/{assessment}', [AssessmentController::class, 'show'])->name('assessments.show');
        Route::post('/assessments/{assessment}/submit', [AssessmentController::class, 'submit'])->name('assessments.submit');
        Route::get('/assessments/{assessment}/export-csv', [AssessmentController::class, 'exportCsv'])->name('assessments.export.csv');
        Route::get('/assessments/{assessment}/gap', [GapDetailController::class, 'edit'])->name('assessments.gap.edit');
        Route::post('/assessments/{assessment}/gap', [GapDetailController::class, 'update'])->name('assessments.gap.update');

        Route::get('/assessments/{assessment}/review', [ReviewController::class, 'review'])->middleware('role:committee_college')->name('assessments.review');
        Route::post('/assessments/{assessment}/review', [ReviewController::class, 'storeRequest'])->middleware('role:committee_college')->name('assessments.review.store');
        Route::get('/assessments/{assessment}/requests', [ReviewController::class, 'requests'])->name('assessments.requests');
        Route::post('/assessments/{assessment}/requests/{reviewRequest}', [ReviewController::class, 'respond'])->name('assessments.requests.respond');

        Route::get('/assessments/{assessment}/approvals', [ApprovalController::class, 'index'])->name('assessments.approvals');
        Route::post('/assessments/{assessment}/approvals', [ApprovalController::class, 'approve'])->name('assessments.approvals.store');
    });
});

require __DIR__.'/auth.php';
