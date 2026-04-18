<?php

use App\Http\Controllers\CetakController;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Export\Index as ExportIndex;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\SuratKeterangan\Index as SuratKeteranganIndex;
use App\Livewire\SuratPengantar\Index as SuratPengantarIndex;
use App\Livewire\Users\Index as UsersIndex;
use App\Livewire\VillageProfile\Index;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::get('dashboard', DashboardIndex::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('village-profile', Index::class)
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('village-profile.index');

Route::get('statement-letters', SuratKeteranganIndex::class)
    ->middleware(['auth', 'verified'])
    ->name('statement-letters.index');

Route::get('introduction-letters', SuratPengantarIndex::class)
    ->middleware(['auth', 'verified'])
    ->name('introduction-letters.index');

Route::get('/surat-keterangan/cetak/{uuid}', [CetakController::class, 'cetakKeterangan'])
    ->name('surat-keterangan.cetak');
Route::get('/surat-pengantar/cetak/{uuid}', [CetakController::class, 'cetakPengantar'])
    ->name('surat-pengantar.cetak');
Route::get('/verifikasi-surat/{uuid}', [CetakController::class, 'verifikasi'])->name('verifikasi.surat');

Route::get('export', ExportIndex::class)
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('export.index');

Route::get('users', UsersIndex::class)
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('users.index');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
