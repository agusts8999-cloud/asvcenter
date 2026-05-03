<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\BankAccountController;
use App\Http\Controllers\Web\CustomerController;
use App\Http\Controllers\Web\BarcodesController;
use App\Http\Controllers\Web\CustomerPaymentController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\DepositEntryController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\ReferenceNoteController;
use App\Http\Controllers\Web\SalesController;
use App\Http\Controllers\Web\SettingsController;
use App\Http\Controllers\Web\ServiceController;
use App\Http\Controllers\Web\SubscriptionController;
use App\Http\Controllers\Web\TransactionController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('barcodes/print', [BarcodesController::class, 'print'])->name('barcodes.print');

    Route::resource('vendors', VendorController::class);
    Route::resource('accounts', AccountController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('subscriptions', SubscriptionController::class);
    Route::resource('transactions', TransactionController::class);
    Route::resource('customers', CustomerController::class);
    Route::post('customers/{customer}/payments', [CustomerPaymentController::class, 'store'])->name('customers.payments.store');
    Route::delete('customers/{customer}/payments/{payment}', [CustomerPaymentController::class, 'destroy'])->name('customers.payments.destroy');
    Route::resource('sales', SalesController::class);
    Route::resource('bank-accounts', BankAccountController::class);
    Route::get('deposits', [DepositEntryController::class, 'index'])->name('deposits.index');
    Route::post('deposits', [DepositEntryController::class, 'store'])->name('deposits.store');
    Route::post('deposits/fx-rate', [DepositEntryController::class, 'updateFxRate'])->name('deposits.fx-rate.update');
    Route::resource('users', UserController::class);

    Route::get('reference-notes/{reference_note}/pdf', [ReferenceNoteController::class, 'pdf'])
        ->name('reference-notes.pdf');
    Route::post('reference-notes/{reference_note}/email', [ReferenceNoteController::class, 'sendMail'])
        ->name('reference-notes.email');
    Route::resource('reference-notes', ReferenceNoteController::class);

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::middleware('can:settings.manage')->group(function () {
            Route::get('/', [SettingsController::class, 'index'])->name('index');
            Route::get('system', [SettingsController::class, 'system'])->name('system');
            Route::post('system', [SettingsController::class, 'updateSystem'])->name('system.update');
            Route::post('config/clear', [SettingsController::class, 'clearConfigCache'])->name('config.clear');

            Route::get('currency', [SettingsController::class, 'currency'])->name('currency');
            Route::post('currency', [SettingsController::class, 'updateCurrency'])->name('currency.update');

            Route::get('locale', [SettingsController::class, 'locale'])->name('locale');
            Route::post('locale', [SettingsController::class, 'updateLocale'])->name('locale.update');

            Route::get('roles', [SettingsController::class, 'roles'])->name('roles');
            Route::get('roles/{role}/edit', [SettingsController::class, 'editRole'])->name('roles.edit');
            Route::put('roles/{role}', [SettingsController::class, 'updateRole'])->name('roles.update');

            Route::get('database', [SettingsController::class, 'database'])->name('database');
            Route::post('database', [SettingsController::class, 'updateDatabase'])->name('database.update');

            Route::get('whatsapp', [SettingsController::class, 'whatsapp'])->name('whatsapp');
            Route::post('whatsapp', [SettingsController::class, 'updateWhatsapp'])->name('whatsapp.update');

            Route::get('telegram', [SettingsController::class, 'telegram'])->name('telegram');
            Route::post('telegram', [SettingsController::class, 'updateTelegram'])->name('telegram.update');

            Route::get('gui', [SettingsController::class, 'gui'])->name('gui');
            Route::post('gui', [SettingsController::class, 'updateGui'])->name('gui.update');

            Route::get('instance-mail', function () {
                return redirect()->route('settings.email');
            });
            Route::post('instance-mail', function () {
                return redirect()->route('settings.email');
            });
            Route::get('email', [SettingsController::class, 'email'])->name('email');
            Route::post('email', [SettingsController::class, 'updateEmail'])->name('email.update');

            Route::get('catalog', [SettingsController::class, 'catalog'])->name('catalog');
            Route::post('catalog', [SettingsController::class, 'updateCatalog'])->name('catalog.update');
        });
    });
});
