<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\SectionController;

use App\Http\Controllers\AdminDashboardController;

use App\Http\Controllers\LessonController;

use App\Http\Controllers\ContentController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;

Route::resource('lessons', LessonController::class);

Route::resource('contents', ContentController::class);
Route::resource('quizzes', QuizController::class);
Route::resource('questions', QuestionController::class);
Route::resource('answers', AnswerController::class);
Route::resource('sections', SectionController::class)->middleware('auth');
Route::resource('units', UnitController::class)->middleware('auth');
Route::get('/', function () {
    return view('auth.login'); // افتراضًا أن صفحة تسجيل الدخول موجودة في resources/views/auth/login.blade.php
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';
 // روابط التحكم بالمستخدمين 
Route::get('/users', [UserController::class, 'index'])->name('users.index'); // عرض قائمة المستخدمين
Route::get('/users/create', [UserController::class, 'create'])->name('users.create'); // إضافة مستخدم جديد
Route::post('/users', [UserController::class, 'store'])->name('users.store'); // تخزين مستخدم جديد
Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show'); // عرض تفاصيل مستخدم معين
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit'); // تعديل مستخدم
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update'); // تحديث بيانات المستخدم
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy'); // حذف مستخدم
//Route::match(['get', 'post'], '/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('user.assign.role');
Route::post('/users/assign-role', [UserController::class, 'assignRole'])->name('user.assign.role');
//Route::post('/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('user.assign.role');
Route::delete('/users/{user}/remove-role/{role}', [UserController::class, 'removeRole'])->name('user.remove.role');
Route::middleware(['auth'])->group(function () {
    Route::resource('roles', RoleController::class);
    Route::resource('permissions', PermissionController::class);
    
});
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
});
Route::get('admin-page',function(){
    return view('admin.index');
});
Route::get('template',function(){
    return view('website.index');
});

