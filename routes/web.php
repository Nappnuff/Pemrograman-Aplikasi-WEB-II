<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DeveloperController;
use App\Http\Controllers\Admin\TeachersController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\StudentsController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\DokumenController;



Route::get('/', function () {
	return redirect()->route('home');
});

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'tampilRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Front-end public pages
Route::get('/home', [PageController::class, 'home'])->name('home'); // menampilkan promosi sekolah
Route::get('/agenda', [PageController::class, 'agenda'])->name('agenda.index'); // daftar agenda + foto (front)
Route::get('/agenda/{agenda}', [PageController::class, 'agendaShow'])->name('agenda.show');
Route::get('/profile', [PageController::class, 'profile'])->name('profile'); // tentang sekolah, visi misi
Route::get('/mapel', [PageController::class, 'mapel'])->name('mapel.index'); // front-end mapel + ekskul
Route::get('/contact', [PageController::class, 'contact'])->name('contact'); // contact + feedback form
Route::post('/contact/feedback', [PageController::class, 'submitFeedback'])->name('contact.feedback');
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('registration.create'); // form pendaftaran
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('registration.store');


// ======= PROTECTED ROUTES (Hanya untuk user yang sudah login) =======
Route::middleware('auth')->group(function () {
	Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
});

// Admin backend (terpisah) - nantinya gunakan middleware khusus admin
Route::prefix('admin')->name('admin.')->group(function () {

    // admin auth
    Route::get('/register', [App\Http\Controllers\Admin\AdminAuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [App\Http\Controllers\Admin\AdminAuthController::class, 'register'])
        ->name('register.post');

    Route::get('/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [App\Http\Controllers\Admin\AdminAuthController::class, 'login'])
        ->name('login.post');

    Route::post('/logout', [App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])
        ->name('logout');

    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('teachers', TeachersController::class);
        Route::resource('news', NewsController::class);
        Route::resource('developer', DeveloperController::class);
        Route::resource('agenda', AgendaController::class);
        Route::resource('admin', AdminController::class);
        Route::resource('registration', RegistrationController::class);
        Route::resource('students', StudentsController::class);
        Route::resource('feedback', 'Admin\FeedbackController');
        Route::patch('feedback/{id}/mark-as-read', [FeedbackController::class, 'markAsRead'])->name('admin.feedback.markAsRead');
        Route::patch('feedback/{id}/mark-as-unread', [FeedbackController::class, 'markAsUnread'])->name('admin.feedback.markAsUnread');
        Route::resource('contact', ContactController::class);
        Route::resource('mapel', MapelController::class);
        Route::resource('dokumen', DokumenController::class);


        Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])
            ->name('settings.index');

        Route::post('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])
            ->name('settings.update');

    });
});