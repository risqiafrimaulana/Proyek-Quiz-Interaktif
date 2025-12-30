<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\AdminSubjectController;
use App\Http\Controllers\Admin\AdminQuizController;
use App\Http\Controllers\Admin\AdminQuestionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::post('/about/upload-photo/{id}', [AboutController::class, 'uploadPhoto'])->name('about.upload');

// Welcome / Landing Page
Route::get('/', function () {
    return view ('welcome');
})->name('welcome');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Subjects
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/{subject}', [SubjectController::class, 'show'])->name('subjects.show');
    
    // Quiz Routes
    Route::get('/quiz/{quiz}', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/subjects/{subject}/quiz/{quiz}/start', [QuizController::class, 'start'])->name('quiz.start');
    Route::get('/subjects/{subject}/quiz/{quiz}/take/{attempt}', [QuizController::class, 'take'])->name('quiz.take');
    Route::post('/quiz/{attempt}/save-answer', [QuizController::class, 'saveAnswer'])->name('quiz.saveAnswer');
    Route::post('/quiz/{attempt}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/review/{attempt}', [QuizController::class, 'review'])->name('quiz.review');
    
    // Activity
    Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    
    // Profile
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');

});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('admin.subjects.index');
    })->name('dashboard');
    
    // Subject Management
    Route::resource('subjects', AdminSubjectController::class);
    
    // Quiz Management
    Route::resource('quizzes', AdminQuizController::class);
    
    // Question Management
    Route::get('/quizzes/{quiz}/questions', [AdminQuestionController::class, 'index'])->name('questions.index');
    Route::get('/quizzes/{quiz}/questions/create', [AdminQuestionController::class, 'create'])->name('questions.create');
    Route::post('/quizzes/{quiz}/questions', [AdminQuestionController::class, 'store'])->name('questions.store');
    Route::get('/questions/{question}/edit', [AdminQuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/questions/{question}', [AdminQuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [AdminQuestionController::class, 'destroy'])->name('questions.destroy');
});