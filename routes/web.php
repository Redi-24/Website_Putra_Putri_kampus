    <?php

    use App\Http\Controllers\Admin\AboutController;
    use App\Http\Controllers\Admin\BeritaController;
    use App\Http\Controllers\Admin\DashboardController;
    use App\Http\Controllers\Admin\GaleriController;
    use App\Http\Controllers\Admin\ProgramKerjaController;
    use App\Http\Controllers\Admin\GaleriCategoryController;
    use App\Http\Controllers\ProfileController;
    use Illuminate\Support\Facades\Route;

    /*
    |--------------------------------------------------------------------------
    | Public Website
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return view('welcome');
    });

    /*
    |--------------------------------------------------------------------------
    | Admin
    |--------------------------------------------------------------------------
    //     });

    // Route::prefix('admin')->group(function () {
    */

    Route::middleware(['auth', 'verified'])
        ->prefix('admin')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('admin.dashboard');

                                    // About
    // ---------------------------------------------------------------------------------------------
            Route::get('/about', [AboutController::class, 'index'])
                ->name('admin.about.index');

            Route::get('/about/edit', [AboutController::class, 'edit'])
                ->name('admin.about.edit');

            Route::put('/about', [AboutController::class, 'update'])
                ->name('admin.about.update');

                                    // Berita
    // ---------------------------------------------------------------------------------------------
            Route::get('/berita', [BeritaController::class, 'index'])
                ->name('admin.berita.index');
        
            Route::get('/berita/create', [BeritaController::class,'create'])
                ->name('admin.berita.create');

            Route::post('berita', [BeritaController::class,'store'])
                ->name('admin.berita.store');

            Route::get('/berita/{id}/edit', [BeritaController::class,'edit'])
                ->name('admin.berita.edit');

            Route::put('/berita/{id}/update', [BeritaController::class, 'update'])
                ->name('admin.berita.update');

            Route::delete('/berita/{id}/destroy', [BeritaController::class, 'destroy'])
                ->name('admin.berita.destroy');

                                    // Program kerja
    // --------------------------------------------------------------------------------------------
            Route::get('/proker', [ProgramKerjaController::class, 'index'])
                ->name('admin.proker.index');

            Route::get('/proker.create', [ProgramKerjaController::class, 'create'])
                ->name('admin.proker.create');

            Route::post('/proker.store', [ProgramKerjaController::class, 'store'])
                ->name('admin.proker.store');

            Route::get('/proker/{id}', [ProgramKerjaController::class, 'show'])
                ->name('admin.proker.show');

            Route::get('/proker/{id}/edit', [ProgramKerjaController::class, 'edit'])
                ->name('admin.proker.edit');

            Route::put('/proker/{id}/update', [ProgramKerjaController::class, 'update'])
                ->name('admin.proker.update');

            Route::delete('/proker/{id}/destroy', [ProgramKerjaController::class, 'destroy'])
                ->name('admin.proker.destroy');

                                    // Galeri album
    // ------------------------------------------------------------------------------------------                                 
            Route::get('/galeri', [GaleriController::class, 'index'])
                ->name('admin.galeri.index');
                
            Route::get('/galeri.create', [GaleriController::class, 'create'])
                ->name('admin.galeri.album');

            Route::post('/galeri.store', [GaleriController::class, 'store'])
                ->name('admin.album.store');

             Route::get('/galeri.{galeri}', [GaleriController::class, 'show'])
                ->name('admin.galeri.show');

            
                

                                   // Galeri category
    // ------------------------------------------------------------------------------------------           
            Route::get('/category', [GaleriCategoryController::class, 'index'])
                ->name('admin.galeri.category.index');

            Route::get('/category.create', [GaleriCategoryController::class, 'create'])
                ->name('admin.galeri.category.create');

            Route::post('/category.store', [GaleriCategoryController::class, 'store'])
                ->name('admin.galeri.category.store');

            Route::get('/category/{id}/edit', [GaleriCategoryController::class, 'edit'])
                ->name('admin.galeri.category.edit');

            Route::put('/category/{id}/update', [GaleriCategoryController::class, 'update'])
                ->name('admin.galeri.categori.update');

            Route::delete('/category/{id}/destroy', [GaleriCategoryController::class, 'destroy'])
                ->name('admin.galeri.category.destroy');

    });
    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        Route::get('/profile', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::delete('/profile', [ProfileController::class, 'destroy'])
            ->name('profile.destroy');

    });

    require __DIR__.'/auth.php';