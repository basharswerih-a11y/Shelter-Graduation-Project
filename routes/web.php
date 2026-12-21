<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\ArrivalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\FamilyController;
use App\Http\Controllers\Admin\IndividualController;
use App\Http\Controllers\Admin\NeedController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Password;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => ['required', 'email']]);
        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withErrors(['email' => __($status)]);
    })->name('password.email');
});

// التسجيل العام مغلق؛ المدير وحده ينشئ حسابات الموظفين من لوحة التحكم.
Route::get('/register', function () {
    return redirect('/login')->with('status', 'إنشاء الحسابات متاح لمدير المركز فقط.');
})->name('register');

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/families', [FamilyController::class, 'index']);
    Route::post('/families', [FamilyController::class, 'store']);
    Route::put('/families/{id}', [FamilyController::class, 'update']);
    Route::delete('/families/{id}', [FamilyController::class, 'destroy']);

    Route::get('/individuals', [IndividualController::class, 'index']);
    Route::post('/individuals', [IndividualController::class, 'store']);
    Route::put('/individuals/{id}', [IndividualController::class, 'update']);
    Route::delete('/individuals/{id}', [IndividualController::class, 'destroy']);

    Route::get('/needs', [NeedController::class, 'index']);
    Route::post('/needs', [NeedController::class, 'store']);
    Route::put('/needs/{id}', [NeedController::class, 'update']);
    Route::patch('/needs/{id}/status', [NeedController::class, 'updateStatus']);

    Route::get('/arrivals', [ArrivalController::class, 'index']);
    Route::post('/arrivals', [ArrivalController::class, 'store']);

    Route::get('/facilities', [FacilityController::class, 'index']);
    Route::get('/facilities/{id}', [FacilityController::class, 'show']);

    // إدارة حسابات الموظفين محصورة بحساب المدير.
    Route::middleware('admin')->group(function () {
        Route::post('/facilities', [FacilityController::class, 'store']);
        Route::put('/facilities/{id}', [FacilityController::class, 'update']);
        Route::delete('/facilities/{id}', [FacilityController::class, 'destroy']);

        Route::get('/permissions', [PermissionController::class, 'index']);
        Route::post('/permissions', [PermissionController::class, 'store']);
        Route::patch('/permissions/{id}/toggle', [PermissionController::class, 'toggle']);
        Route::delete('/permissions/{id}', [PermissionController::class, 'destroy']);
        Route::patch('/permissions/{id}/password', [PermissionController::class, 'resetPassword']);
    });

    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/activity', [ActivityController::class, 'index']);

    Route::get('/profile', [ProfileController::class, 'index']);
    Route::post('/profile/password', [ProfileController::class, 'updatePassword']);
});
