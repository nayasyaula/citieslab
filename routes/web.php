<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NavbarFooterController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NuaController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes - Protected by Authentication
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])->name('admin.dashboard.stats');
    /*
    |--------------------------------------------------------------------------
    | Home Page Management
    |--------------------------------------------------------------------------
    */
    // routes/web.php
    Route::prefix('home')->name('admin.home.')->group(function () {
        Route::get('/edit', [HomeController::class, 'edit'])->name('edit');
        Route::put('/update', [HomeController::class, 'update'])->name('update');
        Route::post('/update-order', [HomeController::class, 'updateOrder'])->name('update-order');
        Route::post('/{id}/toggle-status', [HomeController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Hero slides AJAX routes
    Route::prefix('hero-slides')->name('hero-slides.')->group(function () {
        Route::get('/{id}', [HomeController::class, 'getHeroSlide'])->name('show');
        Route::post('/', [HomeController::class, 'storeHeroSlide'])->name('store');
        Route::post('/{id}/update', [HomeController::class, 'updateHeroSlide'])->name('update');
        Route::delete('/{id}', [HomeController::class, 'destroyHeroSlide'])->name('destroy');
        Route::post('/{id}/toggle', [HomeController::class, 'toggleHeroSlide'])->name('toggle');
    });

    // Features AJAX routes
    Route::prefix('features')->name('features.')->group(function () {
        Route::post('/{id}/toggle', [HomeController::class, 'toggleFeature'])->name('toggle');
    });

    /*
    |--------------------------------------------------------------------------
    | About Page Management
    |--------------------------------------------------------------------------
    */
    Route::get('/about/edit', [AboutController::class, 'edit'])->name('admin.about.edit');
Route::post('/about/introduction', [AboutController::class, 'updateIntroduction'])->name('admin.about.update-introduction');
Route::post('/about/foundation', [AboutController::class, 'updateFoundation'])->name('admin.about.update-foundation');
    // Activities CRUD
    Route::get('/activities/{id}', [AboutController::class, 'getActivity'])->name('admin.activities.show');
    Route::post('/activities', [AboutController::class, 'storeActivity'])->name('admin.activities.store');
    Route::post('/activities/{id}/update', [AboutController::class, 'updateActivity'])->name('admin.activities.update');
    Route::delete('/activities/{id}', [AboutController::class, 'destroyActivity'])->name('admin.activities.destroy');
    /*
    |--------------------------------------------------------------------------
    | Publications Management
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/publications')->name('admin.publications.')->group(function () {
        Route::get('/', [PublicationController::class, 'index'])->name('index');
        Route::get('/create', [PublicationController::class, 'create'])->name('create');
        Route::post('/', [PublicationController::class, 'store'])->name('store');
        Route::get('/{publication}/edit', [PublicationController::class, 'edit'])->name('edit');
        Route::put('/{publication}', [PublicationController::class, 'update'])->name('update');
        Route::delete('/{publication}', [PublicationController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | News & Events Management
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/news')->name('admin.news.')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('index');
        Route::get('/create', [NewsController::class, 'create'])->name('create');
        Route::post('/', [NewsController::class, 'store'])->name('store');
        Route::get('/{news}/edit', [NewsController::class, 'edit'])->name('edit');
        Route::put('/{news}', [NewsController::class, 'update'])->name('update');
        Route::delete('/{news}', [NewsController::class, 'destroy'])->name('destroy');
    });

    Route::get('/events', [EventController::class, 'index'])->name('admin.events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('admin.events.create');
    Route::post('/events', [EventController::class, 'store'])->name('admin.events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('admin.events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('admin.events.destroy');
    
    // AJAX routes
    Route::post('/events/{event}/rename-image', [EventController::class, 'renameImage'])->name('admin.events.rename-image');
    Route::post('/events/{event}/update-status', [EventController::class, 'updateStatus'])->name('admin.events.update-status');

    // Videos Routes
    Route::resource('videos', VideoController::class);

    /*
    |--------------------------------------------------------------------------
    | Gallery Management
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/gallery')->name('admin.gallery.')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::get('/create', [GalleryController::class, 'create'])->name('create');
        Route::post('/', [GalleryController::class, 'store'])->name('store');

        // Hero section
        Route::get('/hero/edit', [GalleryController::class, 'editHero'])->name('hero.edit');
        Route::put('/hero/update', [GalleryController::class, 'updateHero'])->name('hero.update');

        // Single item operations
        Route::get('/{galleryItem}/edit', [GalleryController::class, 'edit'])->name('edit');
        Route::put('/{galleryItem}', [GalleryController::class, 'update'])->name('update');
        Route::delete('/{galleryItem}', [GalleryController::class, 'destroy'])->name('destroy');
        Route::post('/{galleryItem}/toggle-status', [GalleryController::class, 'toggleStatus'])->name('toggle-status');
    });

    /*
    |--------------------------------------------------------------------------
    | Contact Page Management
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/contact')->name('admin.contact.')->group(function () {
        Route::get('/edit', [ContactController::class, 'edit'])->name('edit');
        Route::put('/update', [ContactController::class, 'update'])->name('update');
    });

    /*
    |--------------------------------------------------------------------------
    | Navigation & Footer Management
    |--------------------------------------------------------------------------
    */
    Route::post('/navigation/update/{navigation}', [NavbarFooterController::class, 'update'])->name('admin.navigation.update');
    Route::post('/navigation/update-order', [NavbarFooterController::class, 'updateOrder'])->name('admin.navigation.update-order');

    Route::put('/footer/update', [NavbarFooterController::class, 'updateFooter'])->name('admin.footer.update');

    Route::get('/navbar-footer', [NavbarFooterController::class, 'edit'])->name('admin.navbar-footer.edit');    /*
    |--------------------------------------------------------------------------
    | NUA URL Management
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/nua')->name('admin.nua.')->group(function () {
        Route::get('/edit', [NuaController::class, 'edit'])->name('edit');
        Route::put('/update', [NuaController::class, 'update'])->name('update');
    });

    Route::prefix('admin')->name('admin.')->group(function () {

        // Hero management routes
        Route::prefix('hero')->name('hero.')->group(function () {
            // List all heroes
            Route::get('/', [HeroController::class, 'index'])->name('index');

            // Edit hero for specific page (dynamic parameter)
            Route::get('/{page}/edit', [HeroController::class, 'edit'])->name('edit');

            // Update hero for specific page
            Route::put('/{page}/update', [HeroController::class, 'update'])->name('update');
        });
    });

     Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

     Route::resource('users', UserController::class);
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggle-status');
    Route::post('users/{user}/impersonate', [UserController::class, 'impersonate'])
        ->name('users.impersonate')
        ->middleware('permission:users.impersonate');
    Route::post('stop-impersonating', [UserController::class, 'stopImpersonating'])
        ->name('users.stop-impersonating');

    // Role Management
    Route::get('/role-permissions', [RolePermissionController::class, 'index'])->name('role-permissions.index');
    Route::get('/role-permissions/{role}/edit', [RolePermissionController::class, 'edit'])->name('role-permissions.edit');
    Route::post('/role-permissions/{role}', [RolePermissionController::class, 'update'])->name('role-permissions.update');
    Route::post('/role-permissions', [RolePermissionController::class, 'store'])->name('role-permissions.store');
    Route::post('/role-permissions/{role}/update', [RolePermissionController::class, 'updateRole'])->name('role-permissions.update-role');
    Route::delete('/role-permissions/{role}', [RolePermissionController::class, 'destroy'])->name('role-permissions.destroy');
    Route::get('/role-permissions/{role}', [RolePermissionController::class, 'show'])->name('role-permissions.show');

    // Site Settings
    Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/favicon', [SiteSettingController::class, 'uploadFavicon'])->name('settings.favicon');
});

/*
|--------------------------------------------------------------------------
| Public Routes - Website Pages
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'show'])->name('home');
Route::get('/about', [AboutController::class, 'show'])->name('about');
Route::get('/gallery', [GalleryController::class, 'show'])->name('gallery');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');

// News & Events
Route::get('/news', [NewsController::class, 'indexPublic'])->name('news');
Route::get('/news/{id}', [NewsController::class, 'showPublic'])->name('news.show');
// Route::get('/events', [EventController::class, 'indexPublic'])->name('events');
Route::get('/events/{slug}', [EventController::class, 'showPublic'])->name('events.show');
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');

// Publications
Route::get('/publications', [PublicationController::class, 'index'])->name('publications.index');
Route::get('/publications/{id}/preview', [PublicationController::class, 'preview'])->name('publications.preview');
Route::get('/publications/{id}/download', [PublicationController::class, 'download'])->name('publications.download');
Route::get('/publications/{id}/{slug?}', [PublicationController::class, 'show'])->name('publications.show');

// API Routes
Route::get('/api/nua/url', [NuaController::class, 'getUrl']);

// routes/web.php (temporary route)
Route::get('/fix-publication-urls', function () {
    $publications = \App\Models\Publication::all();

    foreach ($publications as $publication) {
        $updated = false;

        // Perbaiki image_url
        if ($publication->image_url) {
            $imageUrl = $publication->image_url;

            // Hapus URL ganda
            if (strpos($imageUrl, 'http://127.0.0.1:8000/storage/http') === 0) {
                $imageUrl = str_replace('http://127.0.0.1:8000/storage/', '', $imageUrl);
                $publication->image_url = $imageUrl;
                $updated = true;
            }

            // Hapul 'storage/' dari awal jika ada URL lengkap setelahnya
            if (strpos($imageUrl, 'storage/http') === 0) {
                $imageUrl = str_replace('storage/', '', $imageUrl);
                $publication->image_url = $imageUrl;
                $updated = true;
            }

            // Jika sudah URL lengkap, biarkan saja
            if (filter_var($imageUrl, FILTER_VALIDATE_URL)) {
                // Sudah benar
            }
            // Jika local path, pastikan tidak ada 'storage/' di awal
            elseif (strpos($imageUrl, 'storage/') === 0) {
                // Sudah benar formatnya
            }
            // Jika path tanpa 'storage/', tambahkan
            elseif (!empty($imageUrl) && strpos($imageUrl, 'storage/') !== 0) {
                $publication->image_url = 'storage/' . $imageUrl;
                $updated = true;
            }
        }

        // Perbaiki pdf_file
        if ($publication->pdf_file) {
            $pdfFile = $publication->pdf_file;

            if (strpos($pdfFile, 'storage/') !== 0 && !filter_var($pdfFile, FILTER_VALIDATE_URL)) {
                $publication->pdf_file = 'storage/' . $pdfFile;
                $updated = true;
            }
        }

        if ($updated) {
            $publication->save();
            echo "Updated publication: {$publication->title}<br>";
        }
    }

    return "Database cleanup completed!";
})->middleware('auth');
