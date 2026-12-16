<?php

use App\Livewire\Admin\AdminDossiers;
use App\Livewire\Auth\RegisterClient;
use App\Livewire\Client\ClientDossier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/inscription', RegisterClient::class)->name('client.register');

Route::middleware('auth')->group(function (): void {
    Route::get('/mon-dossier', ClientDossier::class)->name('client.dossier');
    Route::get('/admin/dossiers', AdminDossiers::class)->name('admin.dossiers');

    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();
        $team = $user?->currentTeam ?? (method_exists($user, 'personalTeam') ? $user?->personalTeam() : null);
        $slug = $team?->slug ?? 'md-consulting';

        return redirect("/{$slug}/dashboard");
    });

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});

Route::any('/settings', function () {
    return redirect('/mon-dossier');
})->middleware('auth');

Route::middleware(['auth'])->group(function (): void {
    Route::get('/{current_team}/dashboard', function (string $currentTeam) {
        return view('dashboard', ['currentTeam' => $currentTeam]);
    })->name('dashboard');
});
require __DIR__.'/settings.php';
