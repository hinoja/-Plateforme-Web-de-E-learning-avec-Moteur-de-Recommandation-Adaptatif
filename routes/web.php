<?php

use App\Http\Controllers\CoursesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseActionController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\LearnerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecommendationController;

// Routes publiques
Route::get('/', [CoursesController::class, 'index'])->name('courses.index');
Route::get('/courses/search', [CoursesController::class, 'search'])->name('courses.search');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/instructors', [InstructorController::class, 'index'])->name('instructors.index');
Route::get('/instructors/{instructor}', [InstructorController::class, 'show'])->name('instructors.show');

// Routes protégées par l'authentification
Route::get('/courses/{course}', [CoursesController::class, 'show'])->name('courses.show');
Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin routes
    Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
        // Dashboard principal
        Route::get('/dashboard', [StatisticController::class, 'dashboard'])->name('dashboard');

        // Statistiques détaillées - renvoie une vue
        Route::get('/statistics', [StatisticController::class, 'statistics'])->name('statistics');

        // API pour les données du dashboard (AJAX) - renvoie du JSON
        Route::get('/dashboard/api/stats', [StatisticController::class, 'dashboardStats'])->name('dashboard.stats');

        // Autres routes admin
        Route::resource('categories', CategoryController::class)->except(['index', 'show']);
        Route::get('/users', [StatisticController::class, 'users'])->name('users.index');
        Route::get('/courses', [StatisticController::class, 'courses'])->name('courses.index');
    });

    // Course creation and management routes (restricted to instructors)
    Route::middleware('auth')->group(function () {
        // Routes CRUD pour les cours
        Route::get('/courses/create', [CoursesController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CoursesController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}/edit', [CoursesController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [CoursesController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [CoursesController::class, 'destroy'])->name('courses.destroy');

        // Routes de gestion des cours
        Route::post('/courses/{course}/publish', [CoursesController::class, 'publish'])->name('courses.publish');
        Route::post('/courses/{course}/unpublish', [CoursesController::class, 'unpublish'])->name('courses.unpublish');
    });

    // Instructor routes
    Route::prefix('instructor')->middleware('role:instructor')->name('instructor.')->group(function () {
        Route::get('/dashboard', [InstructorController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [InstructorController::class, 'courses'])->name('courses');
        Route::get('/earnings', [InstructorController::class, 'earnings'])->name('earnings');
        Route::get('/students', [InstructorController::class, 'students'])->name('students');

        // Routes pour la gestion des cours
        Route::get('/courses/{course}/lessons', [InstructorController::class, 'courseLessons'])->name('courses.lessons');
        Route::get('/courses/{course}/students', [InstructorController::class, 'courseStudents'])->name('courses.students');
        Route::get('/courses/{course}/stats', [InstructorController::class, 'courseStats'])->name('courses.stats');
    });

    // Learner routes
    Route::middleware('role:learner')->prefix('learner')->name('learner.')->group(function () {
        Route::get('/dashboard', [LearnerController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [LearnerController::class, 'courses'])->name('courses');
        Route::get('/wishlist', [LearnerController::class, 'wishlist'])->name('wishlist');
        Route::get('/certificates', [LearnerController::class, 'certificates'])->name('certificates');
        Route::get('/favorites', [LearnerController::class, 'favorites'])->name('favorites');
        Route::post('/favorites/toggle/{course}', [LearnerController::class, 'toggleFavorite'])->name('favorites.toggle');
    });

    // Lesson management (restricted to instructors)
    Route::middleware('auth')->prefix('lessons')->name('lessons.')->group(function () {
        Route::post('/', [LessonController::class, 'store'])->name('store');
        Route::put('/{lesson}', [LessonController::class, 'update'])->name('update');
        Route::delete('/{lesson}', [LessonController::class, 'destroy'])->name('delete');
        Route::post('/reorder', [LessonController::class, 'reorder'])->name('reorder');
    });

    // Course actions & learning (for learners)
    Route::middleware('role:learner')->prefix('courses')->name('courses.')->group(function () {
        Route::post('/{course}/enroll', [EnrollmentController::class, 'enroll'])->name('enroll');
        Route::post('/{course}/toggle-like', [CourseActionController::class, 'toggleLike'])->name('toggle-like');
        Route::post('/{course}/rate', [CourseActionController::class, 'rate'])->name('rate');
        Route::get('/{course}/learn', [CourseActionController::class, 'learn'])->name('learn');
        Route::post('/{course}/complete-lesson', [CourseActionController::class, 'completeLesson'])->name('complete-lesson');
        Route::post('/{course}/track-progress', [CourseActionController::class, 'trackProgress'])->name('track-progress');
    });

    // API endpoints for dynamic features
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/categories', [CategoryController::class, 'list'])->name('categories.list');
        Route::post('/upload/temp', [CourseActionController::class, 'uploadTemp'])->name('upload.temp');
        Route::delete('/upload/temp', [CourseActionController::class, 'deleteTemp'])->name('upload.delete');
    });

    // Routes du profil
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::post('/avatar', [ProfileController::class, 'updateAvatar'])->name('avatar.update');
    });
});

// Routes API pour les recommandations (utilisées par AJAX/Livewire)
Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::get('/recommendations', [RecommendationController::class, 'getRecommendations']);
    Route::get('/courses/{course}/similar', [RecommendationController::class, 'getSimilarCourses']);
});

// Routes pour les recommandations
Route::middleware('auth')->group(function () {
    Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
});

// Route pour noter un cours
Route::post('/courses/{course:slug}/rate', [CourseActionController::class, 'rate'])->name('courses.rate')->middleware('auth');

// Routes pour les actions sur les cours
Route::post('/courses/{course}/toggle-like', [CourseActionController::class, 'toggleLike'])->name('courses.toggle-like');

// Inclusion des routes d'authentification de Laravel
require __DIR__ . '/auth.php';




















