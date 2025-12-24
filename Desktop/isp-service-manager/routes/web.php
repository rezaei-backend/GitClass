<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RequestWizardController;

use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\RequestController as PanelRequestController;
use App\Http\Controllers\Panel\ServiceController as PanelServiceController;
use App\Http\Controllers\Panel\ServiceController;
use App\Http\Controllers\Panel\VisitDayController;
use App\Http\Controllers\Panel\ExcelController;

/*
|--------------------------------------------------------------------------
| Public (User) Routes - WITHOUT /wizard
|--------------------------------------------------------------------------
| Step 1: /
| Step 2: /mobile
| Step 3: /request
*/

Route::get('/', [RequestWizardController::class, 'showPhoneForm'])
    ->name('wizard.phone');

Route::post('/phone', [RequestWizardController::class, 'handlePhoneForm'])
    ->name('wizard.phone.submit');

Route::get('/mobile', [RequestWizardController::class, 'showMobileForm'])
    ->name('wizard.mobile');

Route::post('/mobile', [RequestWizardController::class, 'submitMobile'])
    ->name('wizard.mobile.submit');

Route::get('/request', [RequestWizardController::class, 'showRequestForm'])
    ->name('wizard.request');

Route::post('/request', [RequestWizardController::class, 'storeRequest'])
    ->name('wizard.request.store');


/*
|--------------------------------------------------------------------------
| Admin Panel Routes - /panel (Auth required)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return redirect()->route('panel.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::prefix('panel')->name('panel.')->middleware(['auth'])->group(function () {

    // /panel -> redirect to dashboard
    Route::get('/', fn() => redirect()->route('panel.dashboard'))
        ->name('home');

    // Dashboard
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // Requests
    Route::get('/requests', [PanelRequestController::class, 'index'])
        ->name('requests.index');

    Route::get('/requests/{request}', [PanelRequestController::class, 'show'])
        ->name('requests.show');
    Route::get('/requests/{request}/download', [\App\Http\Controllers\Panel\RequestController::class, 'download'])
        ->name('requests.download');
    // Services CRUD
    Route::resource('/services', PanelServiceController::class)
        ->names('services');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');

    // فعال/غیرفعال کردن
    Route::post('/services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');
    // Route::get('/excel', [ExcelController::class, 'index'])->name('excel.index');
    // Route::post('/excel/upload', [ExcelController::class, 'upload'])->name('excel.upload');

    Route::get('/excel', [ExcelController::class, 'index'])->name('excel.index');
    Route::post('/excel', [ExcelController::class, 'store'])->name('excel.store');
    Route::post('/excel/{csvFile}/toggle', [ExcelController::class, 'toggle'])->name('excel.toggle');
    Route::delete('/excel/{csvFile}', [ExcelController::class, 'destroy'])->name('excel.destroy');

    Route::get('/visit-days', [VisitDayController::class, 'index'])->name('visit_days.index');
    Route::post('/visit-days/toggle', [VisitDayController::class, 'toggle'])->name('visit_days.toggle');
    Route::post('/visit-days', [VisitDayController::class, 'store'])->name('visit_days.store');
    Route::delete('/visit-days/{visitDay}', [VisitDayController::class, 'destroy'])->name('visit_days.destroy');
});


Route::fallback(function () {
    abort(404);
});

require __DIR__ . '/auth.php';
