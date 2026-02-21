<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerifyCertificateController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Instructor\MaterialController as InstructorMaterialController;
use App\Http\Controllers\Instructor\ModuleController as InstructorModuleController;
use App\Http\Controllers\Participant\CertificateController as ParticipantCertificateController;
use App\Http\Controllers\Participant\DashboardController as ParticipantDashboardController;
use App\Http\Controllers\Participant\MyCourseController;
use App\Http\Controllers\Participant\TransactionController as ParticipantTransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Course catalog (public)
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

// Certificate verification
Route::get('/verify', [VerifyCertificateController::class, 'verify'])->name('verify');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated Routes (All Roles)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Subscribe to course
    Route::get('/courses/{course:slug}/subscribe', [CourseController::class, 'subscribe'])->name('courses.subscribe');
});

/*
|--------------------------------------------------------------------------
| Checkout & Payment Routes (Participants)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'participant'])->group(function () {
    Route::get('/checkout/{course}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{course}', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/success/{transaction}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/pending/{transaction}', [CheckoutController::class, 'pending'])->name('checkout.pending');
    Route::get('/checkout/failed/{transaction}', [CheckoutController::class, 'failed'])->name('checkout.failed');
});

// Payment callbacks (no auth required for Midtrans webhook)
Route::post('/payment/notification', [PaymentCallbackController::class, 'notification'])->name('payment.notification');
Route::get('/payment/finish', [PaymentCallbackController::class, 'finish'])->name('payment.finish');
Route::get('/payment/unfinish', [PaymentCallbackController::class, 'unfinish'])->name('payment.unfinish');
Route::get('/payment/error', [PaymentCallbackController::class, 'error'])->name('payment.error');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Categories
    Route::resource('categories', AdminCategoryController::class);

    // Courses
    Route::resource('courses', AdminCourseController::class);

    // Users
    Route::resource('users', AdminUserController::class);

    // Transactions
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [AdminTransactionController::class, 'show'])->name('transactions.show');
    Route::put('/transactions/{transaction}/status', [AdminTransactionController::class, 'updateStatus'])->name('transactions.update-status');

    // Certificates
    Route::get('/certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [AdminCertificateController::class, 'show'])->name('certificates.show');
    Route::post('/certificates/{certificate}/revoke', [AdminCertificateController::class, 'revoke'])->name('certificates.revoke');
    Route::post('/certificates/{certificate}/restore', [AdminCertificateController::class, 'restore'])->name('certificates.restore');
    Route::post('/certificates/{certificate}/regenerate', [AdminCertificateController::class, 'regenerate'])->name('certificates.regenerate');
});

/*
|--------------------------------------------------------------------------
| Instructor Routes
|--------------------------------------------------------------------------
*/

Route::prefix('instructor')->name('instructor.')->middleware(['auth', 'instructor'])->group(function () {
    Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');

    // Courses
    Route::get('/courses', [InstructorCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [InstructorCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [InstructorCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}', [InstructorCourseController::class, 'show'])->name('courses.show');
    Route::get('/courses/{course}/edit', [InstructorCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [InstructorCourseController::class, 'update'])->name('courses.update');
    Route::post('/courses/{course}/publish', [InstructorCourseController::class, 'publish'])->name('courses.publish');
    Route::post('/courses/{course}/unpublish', [InstructorCourseController::class, 'unpublish'])->name('courses.unpublish');
    Route::get('/courses/{course}/participants', [InstructorCourseController::class, 'participants'])->name('courses.participants');

    // Modules
    Route::post('/courses/{course}/modules', [InstructorModuleController::class, 'store'])->name('modules.store');
    Route::put('/courses/{course}/modules/{module}', [InstructorModuleController::class, 'update'])->name('modules.update');
    Route::delete('/courses/{course}/modules/{module}', [InstructorModuleController::class, 'destroy'])->name('modules.destroy');
    Route::post('/courses/{course}/modules/reorder', [InstructorModuleController::class, 'reorder'])->name('modules.reorder');

    // Materials
    Route::get('/courses/{course}/modules/{module}/materials/create', [InstructorMaterialController::class, 'create'])->name('materials.create');
    Route::post('/courses/{course}/modules/{module}/materials', [InstructorMaterialController::class, 'store'])->name('materials.store');
    Route::get('/courses/{course}/modules/{module}/materials/{material}/edit', [InstructorMaterialController::class, 'edit'])->name('materials.edit');
    Route::put('/courses/{course}/modules/{module}/materials/{material}', [InstructorMaterialController::class, 'update'])->name('materials.update');
    Route::delete('/courses/{course}/modules/{module}/materials/{material}', [InstructorMaterialController::class, 'destroy'])->name('materials.destroy');
    Route::post('/courses/{course}/modules/{module}/materials/reorder', [InstructorMaterialController::class, 'reorder'])->name('materials.reorder');
});

/*
|--------------------------------------------------------------------------
| Participant Routes
|--------------------------------------------------------------------------
*/

Route::prefix('participant')->name('participant.')->middleware(['auth', 'participant'])->group(function () {
    Route::get('/dashboard', [ParticipantDashboardController::class, 'index'])->name('dashboard');

    // My Courses
    Route::get('/courses', [MyCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}/learn', [MyCourseController::class, 'learn'])->name('courses.learn');
    Route::get('/courses/{course}/materials/{material}', [MyCourseController::class, 'material'])->name('courses.material');
    Route::post('/courses/{course}/materials/{material}/complete', [MyCourseController::class, 'completeMaterial'])->name('courses.complete-material');
    Route::post('/courses/{course}/materials/{material}/watch-time', [MyCourseController::class, 'updateWatchTime'])->name('courses.watch-time');

    // Transactions
    Route::get('/transactions', [ParticipantTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{transaction}', [ParticipantTransactionController::class, 'show'])->name('transactions.show');

    // Certificates
    Route::get('/certificates', [ParticipantCertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [ParticipantCertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [ParticipantCertificateController::class, 'download'])->name('certificates.download');
});
