<?php

use App\Enums\Permission as P;
use App\Http\Controllers\Ajax;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrderActionController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RevisionController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\Route;

$perm = fn (P ...$p) => 'permission:'.implode('|', array_map(fn (P $x) => $x->value, $p));

Route::get('/', fn () => auth()->check() ? redirect()->route('home') : view('home'))->name('welcome');

if (app()->environment('local')) {
    Route::get('/_devshot/{email}', function (string $email) {
        auth()->login(\App\Models\User::where('email', $email)->firstOrFail());
        return redirect(request()->query('to', '/home'));
    });
}

Route::middleware(['auth', 'active'])->group(function () use ($perm) {
    // Sends each role to its own starting page.
    Route::get('/home', fn () => redirect()->route(auth()->user()->homeRoute()))->name('home');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Revision files are served to staff and to the owning client (policy decides).
    Route::get('/revisions/{revision}/download', [RevisionController::class, 'download'])->name('revisions.download');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    Route::get('/receipts/{payment}/pdf', [PaymentController::class, 'pdf'])->name('payments.pdf');

    /* ------------------------------------------------------------------ Staff */
    Route::middleware(['staff', 'verified'])->group(function () use ($perm) {
        Route::get('/dashboard', DashboardController::class)->middleware($perm(P::DashboardView))->name('dashboard');

        // Orders — record-level rules live in OrderPolicy.
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/export', [OrderController::class, 'export'])->name('orders.export');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::get('/orders/{order}/job-sheet', [OrderController::class, 'jobSheet'])->name('orders.job-sheet');

        Route::patch('/orders/{order}/stage', [OrderActionController::class, 'stage'])->name('orders.stage');
        Route::patch('/orders/{order}/allocate', [OrderActionController::class, 'allocate'])->name('orders.allocate');
        Route::post('/orders/{order}/cancel', [OrderActionController::class, 'cancel'])->name('orders.cancel');
        Route::post('/orders/{order}/notes', [OrderActionController::class, 'note'])->name('orders.notes');
        Route::post('/orders/{order}/hours', [OrderActionController::class, 'hours'])->name('orders.hours');
        Route::post('/orders/{order}/revisions', [RevisionController::class, 'store'])->name('revisions.store');

        Route::get('/workshop', WorkshopController::class)->middleware($perm(P::ProductionUpdateStage))->name('workshop.index');
        Route::get('/schedule', ScheduleController::class)->middleware($perm(P::ProductionAllocate, P::ProductionUpdateStage))->name('schedule.index');

        Route::get('/materials', [MaterialController::class, 'index'])->middleware($perm(P::MaterialsView))->name('materials.index');
        Route::middleware($perm(P::MaterialsManage))->group(function () {
            Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
            Route::patch('/materials/{material}/adjust', [MaterialController::class, 'adjust'])->name('materials.adjust');
            Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
            Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');
        });

        // Finance
        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::post('/orders/{order}/invoice', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::post('/invoices/{invoice}/void', [InvoiceController::class, 'void'])->name('invoices.void');
        Route::post('/invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('payments.store');

        Route::middleware($perm(P::ReportsView))->group(function () {
            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/{report}/export/{format}', [ReportController::class, 'export'])
                ->whereIn('format', ['pdf', 'xlsx', 'csv'])->name('reports.export');
        });

        // Directory
        Route::middleware($perm(P::ClientsView))->group(function () {
            Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
            Route::get('/clients/create', [ClientController::class, 'create'])->middleware('permission:'.P::ClientsManage->value)->name('clients.create');
            Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
        });
        Route::middleware($perm(P::ClientsManage))->group(function () {
            Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
            Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
            Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
            Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
            Route::post('/clients/{client}/restore', [ClientController::class, 'restore'])->name('clients.restore')->withTrashed();
            Route::post('/clients/{client}/portal-user', [ClientController::class, 'invite'])->name('clients.invite');
        });

        Route::middleware($perm(P::CatalogueManage))->group(function () {
            Route::get('/catalogue', [ProductController::class, 'index'])->name('catalogue.index');
            Route::post('/catalogue/categories', [ProductCategoryController::class, 'store'])->name('categories.store');
            Route::put('/catalogue/categories/{category}', [ProductCategoryController::class, 'update'])->name('categories.update');
            Route::delete('/catalogue/categories/{category}', [ProductCategoryController::class, 'destroy'])->name('categories.destroy');
            Route::get('/catalogue/products/create', [ProductController::class, 'create'])->name('products.create');
            Route::post('/catalogue/products', [ProductController::class, 'store'])->name('products.store');
            Route::get('/catalogue/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
            Route::put('/catalogue/products/{product}', [ProductController::class, 'update'])->name('products.update');
            Route::patch('/catalogue/products/{product}/status', [ProductController::class, 'toggleStatus'])->name('products.status');
        });

        Route::middleware($perm(P::UsersManage))->group(function () {
            Route::get('/people', [UserController::class, 'index'])->name('people.index');
            Route::get('/people/roles', [UserController::class, 'roles'])->name('people.roles');
            Route::get('/people/create', [UserController::class, 'create'])->name('people.create');
            Route::post('/people', [UserController::class, 'store'])->name('people.store');
            Route::get('/people/{user}/edit', [UserController::class, 'edit'])->name('people.edit');
            Route::put('/people/{user}', [UserController::class, 'update'])->name('people.update');
            Route::patch('/people/{user}/status', [UserController::class, 'toggleStatus'])->name('people.status');
        });

        // JSON endpoints used by the AJAX features (session-authenticated, CSRF-protected).
        Route::prefix('ajax')->name('ajax.')->middleware('throttle:120,1')->group(function () use ($perm) {
            Route::get('/search', Ajax\SearchController::class)->name('search');
            Route::get('/clients', [Ajax\LookupController::class, 'clients'])->name('clients');
            Route::get('/workload', Ajax\WorkloadController::class)->middleware($perm(P::DashboardView, P::ProductionAllocate))->name('workload');
            Route::post('/feasibility', Ajax\FeasibilityController::class)->middleware($perm(P::OrdersCreate, P::OrdersUpdate))->name('feasibility');
        });
    });

    /* ------------------------------------------------------------ Client portal */
    Route::prefix('portal')->name('portal.')->middleware($perm(P::PortalAccess))->group(function () {
        Route::get('/', [PortalController::class, 'home'])->name('home');
        Route::get('/orders/{order}', [PortalController::class, 'order'])->name('orders.show');
        Route::post('/revisions/{revision}/review', [PortalController::class, 'review'])->name('revisions.review');
    });
});

require __DIR__.'/auth.php';
