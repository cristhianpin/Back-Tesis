<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => 'api',
    'prefix' => 'v1'
], function () {
    Route::group([
        'prefix' => 'auth'
    ], function () {
        Route::post('/login-admin', [\App\Http\Controllers\Api\AuthController::class, 'loginAdmin'])->name('login-admin');
        Route::post('/sing-create', [\App\Http\Controllers\Api\UserDetailController::class, 'create'])->name('user-detail-create');

    });
});

Route::group([
    'middleware' => ['jwt', 'token.version'],
    'prefix' => 'v1'
], function () {
    Route::group([
        'prefix' => 'auth'
    ], function () {
        Route::get('/user', [\App\Http\Controllers\Api\AuthController::class, 'auth'])->name('auth-user');
        Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout'])->name('auth-logout');
    });
    Route::group([
        'prefix' => 'user'
    ], function () {
        Route::get('/find/{id}', [\App\Http\Controllers\Api\UserController::class, 'find'])->name('user-find');
        Route::put('/reset-password', [\App\Http\Controllers\Api\UserController::class, 'resetPassword'])->name('user-reset-password');
    });
    Route::group([
        'prefix' => 'dashboard'
    ], function () {
        Route::get('/index-dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index'])->name('dashboard-index');
    });
    Route::group([
        'prefix' => 'table-preference'
    ], function () {
        Route::get('/name/{tableName}', [\App\Http\Controllers\Api\TablePreferenceController::class, 'create'])->name('table-preference-create');
        Route::put('/update', [\App\Http\Controllers\Api\TablePreferenceController::class, 'update'])->name('table-preference-index');
    });
    Route::group([
        'prefix' => 'user-detail'
    ], function () {
        Route::get('/index', [\App\Http\Controllers\Api\UserDetailController::class, 'index'])->name('user-detail-index');
        Route::get('/student', [\App\Http\Controllers\Api\UserDetailController::class, 'student'])->name('user-detail-student');
        Route::get('/find/{id}', [\App\Http\Controllers\Api\UserDetailController::class, 'find'])->name('user-detail-find');
        Route::post('/create', [\App\Http\Controllers\Api\UserDetailController::class, 'create'])->name('user-detail-create');
        Route::put('/update', [\App\Http\Controllers\Api\UserDetailController::class, 'update'])->name('user-detail-update');
        Route::delete('/delete/{id}', [\App\Http\Controllers\Api\UserDetailController::class, 'delete'])->name('user-detail-delete');
    });
    Route::group([
        'prefix' => 'course'
    ], function () {
        Route::get('/index', [\App\Http\Controllers\Api\CourseController::class, 'index'])->name('course-index');
        Route::get('/find/{id}', [\App\Http\Controllers\Api\CourseController::class, 'find'])->name('course-find');
        Route::post('/create', [\App\Http\Controllers\Api\CourseController::class, 'create'])->name('course-create');
        Route::put('/update', [\App\Http\Controllers\Api\CourseController::class, 'update'])->name('course-update');
        Route::delete('/delete/{id}', [\App\Http\Controllers\Api\CourseController::class, 'delete'])->name('course-delete');
        Route::get('/plan/index', [\App\Http\Controllers\Api\PlanController::class, 'index'])->name('plan-index');
        Route::post('/plan/create', [\App\Http\Controllers\Api\PlanController::class, 'create'])->name('plan-create');
        Route::put('/plan/update', [\App\Http\Controllers\Api\PlanController::class, 'update'])->name('plan-update');
        Route::get('/plan/delete', [\App\Http\Controllers\Api\PlanController::class, 'delete'])->name('plan-delete');

        Route::post('/registration/recommended', [\App\Http\Controllers\Api\RegistrationController::class, 'recommender'])->name('registration-recommender');
        Route::get('/registration/courses', [\App\Http\Controllers\Api\RegistrationController::class, 'activeCourse'])->name('registration-course');
        Route::post('/registration/save', [\App\Http\Controllers\Api\RegistrationController::class, 'saveRegistration'])->name('registration-save');
        Route::get('/registration/my-courses', [\App\Http\Controllers\Api\RegistrationController::class, 'getCoursesService'])->name('registration-get');

        Route::post('/registration/cancel', [\App\Http\Controllers\Api\RegistrationController::class, 'cancelCourse'])->name('registration-get');

    });
    Route::group([
        'prefix' => 'role'
    ], function () {
        Route::get('/index', [\App\Http\Controllers\Api\RoleController::class, 'index'])->name('role-index');
    });
    Route::group([
        'prefix' => 'enrollment'
    ], function () {
        Route::get('/index', [\App\Http\Controllers\Api\EnrollmentController::class, 'index'])->name('enrollment-index');
        Route::post('/create', [\App\Http\Controllers\Api\EnrollmentController::class, 'create'])->name('enrollment-create');
        Route::get('/find/{id}', [\App\Http\Controllers\Api\EnrollmentController::class, 'find'])->name('enrollment-find');
        Route::put('/update', [\App\Http\Controllers\Api\EnrollmentController::class, 'update'])->name('enrollment-update');

    });

    Route::group([
        'prefix' => 'contract'
    ], function () {
        Route::get('/index', [\App\Http\Controllers\Api\ContractController::class, 'index'])->name('contract-index');
        Route::get('/find/{id}', [\App\Http\Controllers\Api\EnrollmentController::class, 'find'])->name('enrollment-find');
        Route::post('/registration/cancel', [\App\Http\Controllers\Api\RegistrationController::class, 'cancelCourse'])->name('registration-get');
        Route::post('/registration/contract', [\App\Http\Controllers\Api\ContractController::class, 'contractCourse'])->name('registration-get');

    });

});

