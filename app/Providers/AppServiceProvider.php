<?php

namespace App\Providers;

use App\Http\Controllers\Admin\ContactDetailController;
use App\Models\ContactDetail;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['partials.footer', 'frontend.contact'], function ($view) {
            $contactDetail = null;

            try {
                $contactDetail = ContactDetailController::seedDefaults() ?? ContactDetail::first();
            } catch (\Throwable $e) {
                $contactDetail = null;
            }

            $view->with('contactDetail', $contactDetail);
        });
    }
}
