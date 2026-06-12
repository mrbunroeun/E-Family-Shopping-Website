<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\VendorRequest;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */

public function boot()
{
       View::composer('admin.*', function ($view) {
        $pendingCount = VendorRequest::where('status', 'pending')->count();
        $view->with('pendingCount', $pendingCount);
    });
}
}