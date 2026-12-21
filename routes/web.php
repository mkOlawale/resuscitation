<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\CourseController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsletterController;
use App\Http\Controllers\Public\PageController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/categories/{slug}', [CourseController::class, 'byCategory'])->name('categories.show');
Route::get('/learning-paths', [PageController::class, 'learningPaths'])->name('learning-paths.index');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store')->middleware('throttle:5,1');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/refund-policy', [PageController::class, 'refund'])->name('refund');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');

Route::post('/webhooks/paystack', [\App\Http\Controllers\WebhookController::class, 'paystack'])->name('webhooks.paystack');
Route::post('/webhooks/flutterwave', [\App\Http\Controllers\WebhookController::class, 'flutterwave'])->name('webhooks.flutterwave');

// Authenticated
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');

    // Learning
    Route::post('/learn/{course}/start', [\App\Http\Controllers\Student\LearningController::class, 'start'])->name('learn.start');
    Route::get('/learn/{course}/lesson/{lesson}', [\App\Http\Controllers\Student\LearningController::class, 'lesson'])->name('learn.lesson');
    Route::post('/learn/{course}/lesson/{lesson}/complete', [\App\Http\Controllers\Student\LearningController::class, 'completeLesson'])->name('learn.complete');
    Route::post('/learn/{course}/lesson/{lesson}/bookmark', [\App\Http\Controllers\Student\LearningController::class, 'toggleBookmark'])->name('learn.bookmark');
    Route::post('/learn/{course}/lesson/{lesson}/notes', [\App\Http\Controllers\Student\LearningController::class, 'saveNote'])->name('learn.notes.store');
    Route::delete('/learn/{course}/lesson/{lesson}/notes/{note}', [\App\Http\Controllers\Student\LearningController::class, 'deleteNote'])->name('learn.notes.delete');

    // Quizzes
Route::get('/learn/{course}/quizzes/{quiz}', [\App\Http\Controllers\Student\QuizController::class, 'show'])->name('quizzes.show');
Route::post('/learn/{course}/quizzes/{quiz}/start', [\App\Http\Controllers\Student\QuizController::class, 'start'])->name('quizzes.start');
Route::get('/learn/{course}/quizzes/{quiz}/attempt/{attempt}', [\App\Http\Controllers\Student\QuizController::class, 'take'])->name('quizzes.take');
Route::post('/learn/{course}/quizzes/{quiz}/attempt/{attempt}/submit', [\App\Http\Controllers\Student\QuizController::class, 'submit'])->name('quizzes.submit');
Route::get('/learn/{course}/quizzes/{quiz}/attempt/{attempt}/result', [\App\Http\Controllers\Student\QuizController::class, 'result'])->name('quizzes.result');

// Payments
Route::get('/checkout/{course}', [\App\Http\Controllers\Student\PaymentController::class, 'checkout'])->name('checkout');
Route::post('/checkout/{course}', [\App\Http\Controllers\Student\PaymentController::class, 'initiate'])->name('checkout.initiate')->middleware('throttle:5,1');
Route::get('/payment/callback', [\App\Http\Controllers\Student\PaymentController::class, 'callback'])->name('payment.callback');

});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Categories
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    // Courses
    Route::resource('courses', AdminCourseController::class);
    Route::post('courses/{course}/toggle-publish', [AdminCourseController::class, 'togglePublish'])->name('courses.toggle-publish');
    Route::post('courses/{course}/toggle-featured', [AdminCourseController::class, 'toggleFeatured'])->name('courses.toggle-featured');
    Route::get('courses/{course}/preview', [AdminCourseController::class, 'preview'])->name('courses.preview');

    // Modules
    Route::prefix('courses/{course}/modules')->name('courses.modules.')->group(function () {
        Route::get('/', [AdminModuleController::class, 'index'])->name('index');
        Route::get('/create', [AdminModuleController::class, 'create'])->name('create');
        Route::post('/', [AdminModuleController::class, 'store'])->name('store');
        Route::post('/reorder', [AdminModuleController::class, 'reorder'])->name('reorder');
        Route::get('/{module}/edit', [AdminModuleController::class, 'edit'])->name('edit');
        Route::put('/{module}', [AdminModuleController::class, 'update'])->name('update');
        Route::delete('/{module}', [AdminModuleController::class, 'destroy'])->name('destroy');

        // Lessons
        Route::prefix('{module}/lessons')->name('lessons.')->group(function () {
            Route::get('/', [AdminLessonController::class, 'index'])->name('index');
            Route::get('/create', [AdminLessonController::class, 'create'])->name('create');
            Route::post('/', [AdminLessonController::class, 'store'])->name('store');
            Route::post('/reorder', [AdminLessonController::class, 'reorder'])->name('reorder');
            Route::get('/{lesson}/edit', [AdminLessonController::class, 'edit'])->name('edit');
            Route::put('/{lesson}', [AdminLessonController::class, 'update'])->name('update');
            Route::delete('/{lesson}', [AdminLessonController::class, 'destroy'])->name('destroy');
        });
    });
    Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class)->except(['show']);
     // Quizzes
        Route::prefix('courses/{course}/quizzes')->name('courses.quizzes.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\QuizController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\QuizController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\QuizController::class, 'store'])->name('store');
            Route::get('/{quiz}/edit', [\App\Http\Controllers\Admin\QuizController::class, 'edit'])->name('edit');
            Route::put('/{quiz}', [\App\Http\Controllers\Admin\QuizController::class, 'update'])->name('update');
            Route::delete('/{quiz}', [\App\Http\Controllers\Admin\QuizController::class, 'destroy'])->name('destroy');

            Route::prefix('{quiz}/questions')->name('questions.')->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\QuizQuestionController::class, 'index'])->name('index');
                Route::get('/create', [\App\Http\Controllers\Admin\QuizQuestionController::class, 'create'])->name('create');
                Route::post('/', [\App\Http\Controllers\Admin\QuizQuestionController::class, 'store'])->name('store');
                Route::get('/{question}/edit', [\App\Http\Controllers\Admin\QuizQuestionController::class, 'edit'])->name('edit');
                Route::put('/{question}', [\App\Http\Controllers\Admin\QuizQuestionController::class, 'update'])->name('update');
                Route::delete('/{question}', [\App\Http\Controllers\Admin\QuizQuestionController::class, 'destroy'])->name('destroy');
            });
        });
});

require __DIR__.'/auth.php';