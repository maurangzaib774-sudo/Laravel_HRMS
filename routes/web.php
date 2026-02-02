<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::resource('employees', \App\Http\Controllers\EmployeeController::class)->middleware('auth');
Route::get('employees/filter', [\App\Http\Controllers\EmployeeController::class, 'filter'])->middleware('auth')->name('employees.filter');
Route::resource('departments', \App\Http\Controllers\DepartmentController::class)->middleware('auth')->only(['index', 'create', 'store']);
Route::resource('skills', \App\Http\Controllers\SkillController::class)->middleware('auth')->only(['index', 'create', 'store']);

Route::post('/check-email', function(\Illuminate\Http\Request $request) {
    $exists = \App\Models\Employee::where('email', $request->email)->exists();
    return response()->json(['unique' => !$exists]);
})->middleware('auth');

require __DIR__.'/auth.php';
