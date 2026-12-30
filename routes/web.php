<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// DEV
if (config('app.env') === 'local') {
    Route::get('/test', fn() => Inertia::render('test'));
    Route::post('/test', fn() => dd(request()->all()));
    Route::get('/view', fn() => Inertia::render('view'));
}

### DEFAULT ROUTES
##################################################
Route::get('/', fn() => redirect()->route('appeal.appeals.index'))->name('home');

### FILES
##################################################
Route::name('upload.')->prefix('/upload')->group(function () {
    Route::post('files/startUpload',    [App\Http\Controllers\Base\UploadController::class, 'startUpload'])->name('startUpload');
    Route::post('chunks/{chunk}',       [App\Http\Controllers\Base\UploadController::class, 'writeChunk'])->name('writeChunk');
});

Route::name('files.')->prefix('/files')->group(function () {
    Route::get('/{file}/download',      [App\Http\Controllers\Base\FileController::class, 'download'])->name('download');
    Route::get('/{file}/show',          [App\Http\Controllers\Base\FileController::class, 'show'])->name('show');
    Route::get('/{file}/errors',        [App\Http\Controllers\Base\FileErrorController::class, 'index'])->name('errors');
});

### HTTP ERRORS
##################################################
Route::get('/403',        fn() => Inertia::render('httpError/index'))->name('forbidden');


### GUEST
##################################################
Route::middleware('guest')->group(function () {
    Route::get('/login',            fn() => Inertia::render('auth/login'))->name('login');

    Route::name('auth.')->group(function () {
        Route::post('/login',                                       [App\Http\Controllers\Auth\UserController::class,  'login'])->name('users.login');
        Route::get('/users/create',                                 [App\Http\Controllers\Auth\UserController::class,  'create'])->name('users.create');
        Route::post('/users/create',                                [App\Http\Controllers\Auth\UserController::class,  'store'])->name('users.store');
    });
});

### AUTH
##################################################
Route::middleware(['auth'])->group(function () {
    Route::resource('/select-division',                                 App\Http\Controllers\Auth\SelectDivisionController::class)->only('index', 'store');
    Route::post('/logout',                                              [App\Http\Controllers\Auth\UserController::class,   'logout'])->name('auth.logout');

    Route::middleware(['current.division'])->group(function () {
        // SYSTEM
        Route::post('/notifications-readed',                             [App\Http\Controllers\Base\NotificationController::class, 'readAll'])->name('notifications-readAll');
        Route::post('/notification-readed',                              [App\Http\Controllers\Base\NotificationController::class, 'read'])->name('notification-read');
        Route::post('/notifications-destroy',                            [App\Http\Controllers\Base\NotificationController::class, 'destroyAll'])->name('notifications.destroy');
        Route::post('/game',                                             [App\Http\Controllers\Base\GameController::class, 'updateScore'])->name('update-score');

        // DASHBOARD
        Route::get('/dashboard',                                          fn() => Inertia::render('dashboard/navigation/DashboardUserData'))->name('dashboard');

        // EMAIL
        Route::name('verification.')->prefix('/email')->group(function () {
            // HACK создать страницу "вам необходимо подтвердить Email" маршрут ниже
            Route::get('/verify',                                       [App\Http\Controllers\Auth\EmailController::class, 'notice'])->name('notice');
            Route::get('/verify/{id}/{hash}',                           [App\Http\Controllers\Auth\EmailController::class, 'verify'])->name('verify')->middleware(['signed']);
            Route::post('/verification-notification',                   [App\Http\Controllers\Auth\EmailController::class, 'send'])->name('send')->middleware(['throttle:6,1']);
        });

        Route::prefix('email')->controller(App\Http\Controllers\Auth\EmailController::class)->group(function () {
            Route::get('/edit', 'edit')->name('email.edit');
            Route::put('/{user}/update', 'update')->name('email.update');
        });

        // PASSWORD
        Route::prefix('password')->controller(App\Http\Controllers\Auth\PasswordController::class)->group(function () {
            Route::get('/edit', 'edit')->name('password.edit');
            Route::put('/{user}/update', 'update')->name('password.update');
        });

        // CHAT
        Route::name('chat.')->prefix('/chat')->group(function () {
            Route::apiResource('/{chat}/messages',                 App\Http\Controllers\Base\ChatMessageController::class)->only(['index', 'store']);
        });

        // BASE
        Route::name('base.')->prefix('/base')->group(function () {
            Route::resource('/users',                                  App\Http\Controllers\Base\UserController::class)->only(['index', 'edit', 'update', 'show']);
        });

        // ADMINISTRATE
        Route::name('administrate.')->prefix('/administrate')->group(function () {
            Route::resource('/cities',                                  App\Http\Controllers\Administrate\CityController::class)->except('show');
            Route::resource('/divisions',                               App\Http\Controllers\Administrate\DivisionController::class)->except('show');
            Route::resource('/payments',                                App\Http\Controllers\Administrate\PaymentController::class)->except('show');
            Route::allResource('/banks',                                App\Http\Controllers\Administrate\BankController::class);
            Route::resource('/financing-types',                         App\Http\Controllers\Administrate\FinancingTypeController::class)->except('show');
            Route::resource('/laws',                                    App\Http\Controllers\Administrate\LawController::class)->except('show');
            Route::resource('/templates',                               App\Http\Controllers\Administrate\TemplateController::class)->except('show');
        });

        // APPEALS
        Route::name('appeal.')->prefix('/appeal')->group(function () {
            Route::resource('/senders',                                 App\Http\Controllers\Appeal\SenderController::class)->only(['index']);
            Route::resource('/theme-groups',                            App\Http\Controllers\Appeal\ThemeGroupController::class)->except('show');
            Route::resource('/themes',                                  App\Http\Controllers\Appeal\ThemeController::class)->except('show');
            Route::resource('/appeals',                                 App\Http\Controllers\Appeal\AppealController::class)->only(['index', 'create', 'store', 'show']);
            Route::prefix('/appeals/{appeal}')->group(function () {
                Route::post('/accept',                     [App\Http\Controllers\Appeal\AppealController::class, 'accept'])->name('accept');
                Route::post('/close',                      [App\Http\Controllers\Appeal\AppealController::class, 'close'])->name('close');
                Route::post('/reaccept',                   [App\Http\Controllers\Appeal\AppealController::class, 'reaccept'])->name('reaccept');
            });
        });

        // FSD
        Route::name('sfr.')->prefix('/sfr')->group(function () {
            Route::name('fsd.')->prefix('/fsd')->group(function () {
                Route::resource('/sfr-files',                               App\Http\Controllers\SFR\FSD\SFRFileController::class)->only(['index', 'create', 'store', 'destroy']);
                Route::resource('/sfr-files/{SFRFile}/result-files',        App\Http\Controllers\SFR\FSD\ResultFileController::class)->only(['index', 'store', 'show']);
                Route::resource('/payment-files',                           App\Http\Controllers\SFR\FSD\PaymentFileController::class)->only(['index', 'create', 'store', 'destroy']);
                Route::resource('/sfr-payment-categories',                  App\Http\Controllers\SFR\FSD\SFRPaymentCategoryController::class)->except(['show']);
                Route::resource('/asp-payment-categories',                  App\Http\Controllers\SFR\FSD\ASPPaymentCategoryController::class)->except(['show']);
                Route::resource('/transit-categories',                      App\Http\Controllers\SFR\FSD\TransitCategoryController::class)->except(['show']);
                Route::resource('/transit-equivalents',                     App\Http\Controllers\SFR\FSD\TransitEquivalentController::class)->only(['index', 'create', 'store']);
                Route::resource('/transit-files',                           App\Http\Controllers\SFR\FSD\TransitFileController::class)->only(['index', 'create', 'store']);
            });
        });

        // PAYMENTS
        Route::name('payment.')->prefix('/payment')->group(function () {
            Route::resource('/bank-contracts',                              App\Http\Controllers\Payment\BankContractController::class)->except('show');
            Route::resource('/events',                                      App\Http\Controllers\Payment\EventController::class)->only(['index', 'create', 'store', 'destroy']);
            Route::resource('/payment-files',                               App\Http\Controllers\Payment\PaymentFileController::class)->only(['index', 'create', 'store', 'destroy']);
            Route::resource('/payment-files/{paymentFile}/recipients',      App\Http\Controllers\Payment\RecipientController::class)->only(['index']);
            Route::resource('/events/{event}/bank-reports',                 App\Http\Controllers\Payment\BankReportController::class)->only(['index', 'create', 'store', 'destroy']);
            Route::resource('/events/{event}/bank-report-archives',         App\Http\Controllers\Payment\BankReportArchiveController::class)->only(['store']);
        });

        // VETERAN
        Route::name('veteran.')->prefix('/veteran')->group(function () {
            Route::resource('/accesses',                                    App\Http\Controllers\Veteran\AccessController::class)->only(['index', 'create', 'store']);
            Route::delete('/accesses',                                      [App\Http\Controllers\Veteran\AccessController::class, 'destroy'])->name('accesses.destroy');
            Route::resource('/dates',                                       App\Http\Controllers\Veteran\DateController::class)->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
            Route::resource('dates/{date}/reports',                         App\Http\Controllers\Veteran\ReportController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
            Route::get('/report',                                           [App\Http\Controllers\Veteran\ReportController::class, 'report'])->name('report');
        });

        // DECEAUSED
        Route::name('buh.')->prefix('/buh')->group(function () {
            Route::name('deceased.')->prefix('/deceased')->group(function () {
                Route::resource('/reports',                     App\Http\Controllers\Buh\Deceased\ReportController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
                Route::resource('/reports/{report}/recipients', App\Http\Controllers\Buh\Deceased\RecipientController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
            });
        });

        // TELEPHONE
        Route::name('telephone.')->prefix('/telephone')->group(function () {
            Route::resource('/accesses',                                    App\Http\Controllers\Telephone\AccessController::class)->only(['index', 'create', 'store']);
            Route::resource('/glossary',                                    App\Http\Controllers\Telephone\GlossaryController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        });
    });
});
