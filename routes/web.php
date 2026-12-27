<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnrollmentController as AdminEnrollmentController;
use App\Http\Controllers\Admin\InstructorController as AdminInstructorController;
use App\Http\Controllers\Admin\LessonController as AdminLessonController;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\QuizQuestionController as AdminQuizQuestionController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Public\CertificateVerificationController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\CourseController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsletterController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Student\CertificateController as StudentCertificateController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\LearningController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\WebhookController;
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
Route::get('/verify-certificate', [CertificateVerificationController::class, 'show'])->name('certificates.verify');
Route::post('/verify-certificate', [CertificateVerificationController::class, 'verify'])->name('certificates.verify.submit')->middleware('throttle:10,1');

// Webhooks
Route::post('/webhooks/paystack', [WebhookController::class, 'paystack'])->name('webhooks.paystack');
Route::post('/webhooks/flutterwave', [WebhookController::class, 'flutterwave'])->name('webhooks.flutterwave');

// Student
Route::middleware(['auth'])->group(function () {
    
       Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->is_instructor) {
            return redirect()->route('instructor.dashboard');
        }
        return redirect()->route('student.dashboard');
    })->name('dashboard');

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/learn/{course}', [LearningController::class, 'courseOverview'])->name('learn.overview');
    Route::post('/learn/{course}/start', [LearningController::class, 'start'])->name('learn.start');
    Route::get('/learn/{course}/lesson/{lesson}', [LearningController::class, 'lesson'])->name('learn.lesson');
    Route::post('/learn/{course}/lesson/{lesson}/complete', [LearningController::class, 'completeLesson'])->name('learn.complete');
    Route::post('/learn/{course}/lesson/{lesson}/bookmark', [LearningController::class, 'toggleBookmark'])->name('learn.bookmark');
    Route::post('/learn/{course}/lesson/{lesson}/notes', [LearningController::class, 'saveNote'])->name('learn.notes.store');
    Route::delete('/learn/{course}/lesson/{lesson}/notes/{note}', [LearningController::class, 'deleteNote'])->name('learn.notes.delete');

    Route::get('/learn/{course}/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/learn/{course}/quizzes/{quiz}/start', [StudentQuizController::class, 'start'])->name('quizzes.start');
    Route::get('/learn/{course}/quizzes/{quiz}/attempt/{attempt}', [StudentQuizController::class, 'take'])->name('quizzes.take');
    Route::post('/learn/{course}/quizzes/{quiz}/attempt/{attempt}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit');
    Route::get('/learn/{course}/quizzes/{quiz}/attempt/{attempt}/result', [StudentQuizController::class, 'result'])->name('quizzes.result');

    Route::get('/checkout/{course}', [StudentPaymentController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{course}', [StudentPaymentController::class, 'initiate'])->name('checkout.initiate')->middleware('throttle:5,1');
    Route::get('/payment/callback', [StudentPaymentController::class, 'callback'])->name('payment.callback');

    Route::get('/certificates', [StudentCertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [StudentCertificateController::class, 'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [StudentCertificateController::class, 'download'])->name('certificates.download');

    Route::post('/courses/{course}/reviews', [\App\Http\Controllers\Student\ReviewController::class, 'store'])->name('courses.reviews.store');
});

// Instructor
Route::middleware(['auth', 'instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/', [InstructorDashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [InstructorCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}/students', [InstructorCourseController::class, 'students'])->name('courses.students');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    Route::resource('courses', AdminCourseController::class);
    Route::post('courses/{course}/toggle-publish', [AdminCourseController::class, 'togglePublish'])->name('courses.toggle-publish');
    Route::post('courses/{course}/toggle-featured', [AdminCourseController::class, 'toggleFeatured'])->name('courses.toggle-featured');
    Route::get('courses/{course}/preview', [AdminCourseController::class, 'preview'])->name('courses.preview');

    Route::prefix('courses/{course}/modules')->name('courses.modules.')->group(function () {
        Route::get('/', [AdminModuleController::class, 'index'])->name('index');
        Route::get('/create', [AdminModuleController::class, 'create'])->name('create');
        Route::post('/', [AdminModuleController::class, 'store'])->name('store');
        Route::post('/reorder', [AdminModuleController::class, 'reorder'])->name('reorder');
        Route::get('/{module}/edit', [AdminModuleController::class, 'edit'])->name('edit');
        Route::put('/{module}', [AdminModuleController::class, 'update'])->name('update');
        Route::delete('/{module}', [AdminModuleController::class, 'destroy'])->name('destroy');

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

    Route::prefix('courses/{course}/quizzes')->name('courses.quizzes.')->group(function () {
        Route::get('/', [AdminQuizController::class, 'index'])->name('index');
        Route::get('/create', [AdminQuizController::class, 'create'])->name('create');
        Route::post('/', [AdminQuizController::class, 'store'])->name('store');
        Route::get('/{quiz}/edit', [AdminQuizController::class, 'edit'])->name('edit');
        Route::put('/{quiz}', [AdminQuizController::class, 'update'])->name('update');
        Route::delete('/{quiz}', [AdminQuizController::class, 'destroy'])->name('destroy');

        Route::prefix('{quiz}/questions')->name('questions.')->group(function () {
            Route::get('/', [AdminQuizQuestionController::class, 'index'])->name('index');
            Route::get('/create', [AdminQuizQuestionController::class, 'create'])->name('create');
            Route::post('/', [AdminQuizQuestionController::class, 'store'])->name('store');
            Route::get('/{question}/edit', [AdminQuizQuestionController::class, 'edit'])->name('edit');
            Route::put('/{question}', [AdminQuizQuestionController::class, 'update'])->name('update');
            Route::delete('/{question}', [AdminQuizQuestionController::class, 'destroy'])->name('destroy');
        });
    });

    Route::resource('coupons', AdminCouponController::class)->except(['show']);

    Route::get('certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::get('certificates/{certificate}', [AdminCertificateController::class, 'show'])->name('certificates.show');
    Route::post('certificates/{certificate}/revoke', [AdminCertificateController::class, 'revoke'])->name('certificates.revoke');
    Route::post('certificates/{certificate}/restore', [AdminCertificateController::class, 'restore'])->name('certificates.restore');

    Route::get('students', [AdminStudentController::class, 'index'])->name('students.index');
    Route::get('students/{student}', [AdminStudentController::class, 'show'])->name('students.show');

    Route::resource('instructors', AdminInstructorController::class)->except(['show']);

    Route::get('enrollments', [AdminEnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('enrollments/create', [AdminEnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('enrollments', [AdminEnrollmentController::class, 'store'])->name('enrollments.store');
    Route::delete('enrollments/{enrollment}', [AdminEnrollmentController::class, 'destroy'])->name('enrollments.destroy');

    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/{payment}/refund', [AdminPaymentController::class, 'refund'])->name('payments.refund');

    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{review}/approve', [AdminReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [AdminReviewController::class, 'reject'])->name('reviews.reject');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    Route::get('messages', [AdminContactController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [AdminContactController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [AdminContactController::class, 'destroy'])->name('messages.destroy');

    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');

    Route::get('notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/send', [AdminNotificationController::class, 'send'])->name('notifications.send');
});

require __DIR__.'/auth.php';