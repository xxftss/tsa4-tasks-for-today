<?php
use App\Http\Controllers\CompletionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
Route::view('/', 'welcome')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/profile', 'profile')->name('profile');
// Register /tasks/create before the /tasks/{task} wildcard.
Route::middleware('auth')->group(function () {
 Route::get('/dashboard', fn () => redirect()->route('tasks.index'))->name('dashboard');
 Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
 Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
 Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->whereNumber('task')->name('tasks.edit');
 Route::match(['put', 'patch'], '/tasks/{task}', [TaskController::class, 'update'])->whereNumber('task')->name('tasks.update');
 Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->whereNumber('task')->name('tasks.destroy');
 Route::get('/notifications', [CompletionController::class, 'index'])->name('notifications.index');
 Route::get('/notifications/{notification}', [CompletionController::class, 'show'])->whereNumber('notification')->name('notifications.show');
});
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/tasks/{task}', [TaskController::class, 'show'])->whereNumber('task')->name('tasks.show');
// tools/setup.php populates the official Breeze auth routes and controllers.
if (file_exists(__DIR__.'/auth.php')) { require __DIR__.'/auth.php'; }
