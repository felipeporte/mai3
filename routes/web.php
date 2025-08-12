<?php

use App\Livewire\Users\UserEdit;
use App\Livewire\Users\UserShow;
use App\Livewire\Users\UserCreate;
use App\Livewire\Users\UserIndex;
use App\Livewire\Athletes\AthleteIndex;
use App\Livewire\Athletes\AthleteCreate;
use App\Livewire\Athletes\AthleteEdit;
use App\Livewire\Athletes\AthleteShow;
use App\Livewire\Bulks\BulkDebt;
use App\Livewire\Tutors\TutorIndex;
use App\Livewire\Tutors\TutorCreate;
use App\Livewire\Tutors\TutorShow;
use App\Livewire\Roles\RoleIndex;
use App\Livewire\Roles\RoleCreate;
use App\Livewire\Roles\RoleEdit;
use App\Livewire\Roles\RoleShow;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\Public\TutorDebtLookup;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/consulta-deuda', TutorDebtLookup::class)
    ->name('deudas.lookup');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    // User routes
    Route::get('users', UserIndex::class)->name('users.index')->middleware('permission:user.view|user.create|user.edit|user.delete');
    Route::get('users/create', UserCreate::class)->name('users.create')->middleware('permission:user.create');
    Route::get('users/{id}/edit', UserEdit::class)->name('users.edit')->middleware('permission:user.edit');
    Route::get('users/{id}', UserShow::class)->name('users.show')->middleware('permission:user.view');
    // Athlete routes
    Volt::route('athletes', AthleteIndex::class)->name('athletes.index')->middleware('permission:athlete.view|athlete.create|athlete.edit|athlete.delete');
    Volt::route('athletes/create', AthleteCreate::class)->name('athletes.create')->middleware('permission:athlete.create');
    Volt::route('athletes/{id}/edit', AthleteEdit::class)->name('athletes.edit')->middleware('permission:athlete.edit');
    Volt::route('athletes/{id}', AthleteShow::class)->name('athletes.show')->middleware('permission:athlete.view');
    // Bulk Debt routes
    Volt::route('bulks/debt', BulkDebt::class)->name('bulks.debt');
    // Roles routes
    Volt::route('roles', RoleIndex::class)->name('roles.index')->middleware('permission:role.view|role.create|role.edit|role.delete');
    Volt::route('roles/create', RoleCreate::class)->name('roles.create')->middleware('permission:role.create');
    Volt::route('roles/{id}/edit', RoleEdit::class)->name('roles.edit')->middleware('permission:role.edit');
    Volt::route('roles/{id}', RoleShow::class)->name('roles.show')->middleware('permission:role.view');
    // Tutor routes
    Volt::route('tutors', TutorIndex::class)->name('tutors.index');
    Volt::route('tutors/create', TutorCreate::class)->name('tutors.create');
    Volt::route('tutors/{id}', TutorShow::class)->name('tutors.show');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
