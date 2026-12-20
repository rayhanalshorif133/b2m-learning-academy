<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseVideoController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\OtpLoginController;
use Illuminate\Support\Facades\Route;

// Landing page: the original index.html (kept identical to the gh-pages site),
// with the student login button + OTP popup added just before </body>.
Route::get('/', function () {
    $html = file_get_contents(resource_path('landing/index.html'));

    // Figures from the database, needed by the page's own script and the info sections:
    // enrolled-student count per course, and App\Services\LandingStats (info.pptx figures).
    $data = '<script>window.enrollCounts = '.json_encode(\App\Models\Course::enrollCounts(), JSON_HEX_TAG)
        .'; window.landingStats = '.json_encode(\App\Services\LandingStats::get(), JSON_HEX_TAG).';</script>';
    $head = stripos($html, '</head>');
    $html = substr_replace($html, $data, $head === false ? 0 : $head, 0);

    // Info sections (from public/info.pptx) go where index.html has <!--@info:name--> markers.
    foreach (['glance', 'tracks', 'learn', 'career', 'impact'] as $section) {
        $html = str_replace("<!--@info:{$section}-->", view("landing.info.{$section}")->render(), $html);
    }

    // Plain string insert: preg_replace would treat "\\" and "$1" in the injected JS as special.
    $pos = strripos($html, '</body>');
    $html = substr_replace($html, view('landing.info.script')->render().view('landing.student-auth')->render(), $pos === false ? strlen($html) : $pos, 0);

    return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
})->name('home');

// Student OTP login (from the landing page popup).
Route::prefix('student')->name('student.')->group(function () {
    Route::post('/otp/send', [OtpLoginController::class, 'send'])
        ->middleware('throttle:10,1')
        ->name('otp.send');
    Route::post('/otp/verify', [OtpLoginController::class, 'verify'])
        ->middleware('throttle:20,1')
        ->name('otp.verify');

    Route::middleware(['auth', 'role:students'])->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/courses', [StudentCourseController::class, 'index'])->name('courses.index');
        Route::get('/my-courses', [StudentCourseController::class, 'mine'])->name('courses.mine');
        Route::get('/courses/{course:slug}/learn', [StudentCourseController::class, 'learn'])->name('courses.learn');
        Route::post('/courses/{course:slug}/enroll', [StudentCourseController::class, 'enroll'])->name('courses.enroll');
        Route::post('/logout', [OtpLoginController::class, 'logout'])->name('logout');
    });
});

// Admin login (/login). Logged-in admins are sent on to /admin/dashboard.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

// /admin: guests are redirected to the login page, admins see the dashboard.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::resource('courses', CourseController::class)->except(['show', 'destroy']);
    Route::resource('courses.videos', CourseVideoController::class)->except(['show'])->scoped();
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
