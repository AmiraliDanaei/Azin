<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\EmployeeTrainingController;
use App\Http\Controllers\Admin\CardController;
use App\Http\Controllers\Admin\ImportController;
use App\Http\Controllers\Admin\SuccessionController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\FactoryController;
use App\Http\Controllers\Admin\EffectivenessController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PositionTrainingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\BackupController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== احراز هویت (بدون نیاز به لاگین) ====================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// صفحه اصلی - ریدایرکت بر اساس وضعیت لاگین
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// ==================== همه روت‌های پنل ادمین ====================
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    
    // داشبورد
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // ==================== همه کاربران لاگین شده (مدیر و سوپر ادمین) ====================
    
    // مدیریت پرسنل
    Route::resource('employees', EmployeeController::class);
    Route::get('/get-sub-departments/{departmentId}', [EmployeeController::class, 'getSubDepartments'])->name('get.sub.departments');
    Route::put('/employees/{employee}/update-stars', [EmployeeController::class, 'updateStars'])->name('employees.update-stars');
    
    // 🆕 مدیریت توانایی پوشش پست‌ها
    Route::get('/employees/{id}/abilities', [EmployeeController::class, 'manageAbilities'])->name('employees.abilities');
    Route::put('/employees/{id}/abilities', [EmployeeController::class, 'updateAbilities'])->name('employees.update-abilities');
    
    // مدیریت اساتید
    Route::resource('instructors', InstructorController::class);
    Route::get('/instructors/{instructor}/rating', [InstructorController::class, 'ratingForm'])->name('instructors.rating.form');
    Route::post('/instructors/{instructor}/rating', [InstructorController::class, 'storeRating'])->name('instructors.rating.store');
    Route::put('/instructors/rating/{rating}', [InstructorController::class, 'updateRating'])->name('admin.instructors.rating.update');
    
    // مدیریت آموزش‌ها
    Route::resource('trainings', TrainingController::class);
    
    // ثبت گذراندن آموزش
    Route::post('/employees/{employee}/complete-training/{training}', [EmployeeTrainingController::class, 'store'])->name('employees.complete-training');
    Route::delete('/employees/{employee}/training/{training}', [EmployeeTrainingController::class, 'destroy'])->name('employees.remove-training');
    Route::post('/employees/{employee}/direct-grade/{training}', [EmployeeTrainingController::class, 'directGrade'])->name('employees.direct-grade');
    Route::put('/employees/training/{training}', [EmployeeTrainingController::class, 'updateGrade'])->name('employees.update-training');
    
    // کارت هوشمند
    Route::get('/employees/{employee}/card', [CardController::class, 'single'])->name('employees.card');
    Route::post('/cards/bulk', [CardController::class, 'bulk'])->name('cards.bulk');
    Route::get('/cards/preview/{employee}', [CardController::class, 'preview'])->name('cards.preview');
    
    // نظرسنجی اثربخشی
    Route::resource('effectiveness', EffectivenessController::class);
    Route::get('/effectiveness/create/{employeeTraining}', [EffectivenessController::class, 'create'])->name('effectiveness.create');
    
    // مدیریت کلاس‌ها
    Route::resource('classes', ClassController::class);
    Route::post('/classes/{id}/enroll', [ClassController::class, 'enroll'])->name('classes.enroll');
    Route::delete('/classes/enrollment/{id}', [ClassController::class, 'unenroll'])->name('classes.unenroll');
    Route::post('/classes/{id}/save-grades', [ClassController::class, 'bulkUpdateGrades'])->name('classes.bulk.update');
    Route::get('/classes/{id}/grades', [ClassController::class, 'grades'])->name('classes.grades');
    
    // روت‌های Ajax برای کلاس‌ها
    Route::post('/classes/ajax-update', [ClassController::class, 'ajaxUpdate'])->name('classes.ajax.update');
    Route::post('/classes/ajax-update-all', [ClassController::class, 'ajaxUpdateAll'])->name('classes.ajax.update.all');
    Route::post('/classes/ajax-delete', [ClassController::class, 'ajaxDelete'])->name('classes.ajax.delete');
    
    // مدیریت کارخانه‌ها
    Route::resource('factories', FactoryController::class);
    
    // ============================================================
    // 🆕 جانشین‌پروری (Succession) - کامل شده
    // ============================================================
    Route::get('/succession', [SuccessionController::class, 'index'])->name('succession.index');
    Route::post('/succession/search', [SuccessionController::class, 'search'])->name('succession.search');
    
    // AJAX روت‌های جانشین‌پروری
    Route::get('/succession/search-ajax', [SuccessionController::class, 'searchAjax'])->name('succession.search.ajax');
    Route::get('/succession/get-successors/{id}', [SuccessionController::class, 'getSuccessors'])->name('succession.get.successors');
    Route::post('/succession/set-official', [SuccessionController::class, 'setOfficialAjax'])->name('succession.set.official.ajax');
    Route::delete('/succession/remove-official/{positionId}', [SuccessionController::class, 'removeOfficialAjax'])->name('succession.remove.official.ajax');
    // ============================================================
    
    // وارد کردن از اکسل
    Route::get('/import', [ImportController::class, 'showForm'])->name('import.form');
    Route::get('/import/template', [ImportController::class, 'downloadTemplate'])->name('import.template');
    Route::post('/import', [ImportController::class, 'import'])->name('import.process');
    
    // مدیریت بکاپ
    Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
    Route::post('/backups', [BackupController::class, 'create'])->name('backups.create');
    Route::get('/backups/download/{filename}', [BackupController::class, 'download'])->name('backups.download');
    Route::delete('/backups/{filename}', [BackupController::class, 'destroy'])->name('backups.destroy');
    Route::get('/backups/restore', [BackupController::class, 'restoreForm'])->name('backups.restore.form');
    Route::post('/backups/restore', [BackupController::class, 'restore'])->name('backups.restore');
    
    // مدیریت ارتباط سمت و آموزش
    Route::get('/position-trainings', [PositionTrainingController::class, 'index'])->name('position-trainings.index');
    Route::get('/position-trainings/{id}', [PositionTrainingController::class, 'show'])->name('position-trainings.show');
    Route::get('/position-trainings/{id}/edit', [PositionTrainingController::class, 'edit'])->name('position-trainings.edit');
    Route::put('/position-trainings/{id}', [PositionTrainingController::class, 'update'])->name('position-trainings.update');
    
    // ==================== فقط Super Admin ====================
    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});