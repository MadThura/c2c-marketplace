<?php

namespace Modules\Categories\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Categories\Models\Category;
use Modules\Categories\Policies\CategoryPolicy;

class CategoriesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Category::class, CategoryPolicy::class);

        Route::middleware('web')->group(__DIR__.'/../Http/routes.php');

    }
}
