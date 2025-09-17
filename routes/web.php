<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

// Fuse Test Application Routes
Route::prefix('fuse-tests')->name('fuse-tests.')->group(function () {
    // Test Dashboard
    Route::get('/', function () {
        return view('livewire.fuse-tests.dashboard');
    })->name('dashboard');

    // Control Components (correctly implemented)
    Route::prefix('control')->name('control.')->group(function () {
        Volt::route('simple-form', 'fuse-tests.control.simple-form')->name('simple-form');
        Volt::route('event-dispatcher', 'fuse-tests.control.event-dispatcher')->name('event-dispatcher');
        Volt::route('alpine-integration', 'fuse-tests.control.alpine-integration')->name('alpine-integration');
    });

    // Error Components (intentionally flawed)
    Route::prefix('errors')->name('errors.')->group(function () {
        Volt::route('broken-bindings', 'fuse-tests.errors.broken-bindings')->name('broken-bindings');
        Volt::route('bad-events', 'fuse-tests.errors.bad-events')->name('bad-events');
        Volt::route('method-issues', 'fuse-tests.errors.method-issues')->name('method-issues');
        Volt::route('dead-code', 'fuse-tests.errors.dead-code')->name('dead-code');
    });

    // Todo Application Components
    Route::prefix('todo')->name('todo.')->group(function () {
        Volt::route('list', 'fuse-tests.todo.todo-list')->name('list');
        Volt::route('item', 'fuse-tests.todo.todo-item')->name('item');
        Volt::route('form', 'fuse-tests.todo.todo-form')->name('form');
    });
});

require __DIR__.'/auth.php';
