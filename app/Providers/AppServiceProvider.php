<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        /*
        |------------------------------------------------------------------
        | cPanel public directory
        |------------------------------------------------------------------
        |
        | The Laravel project lives in /home/gpointxc/gadgetpoint while the
        | domain document root is /home/gpointxc/public_html. On the live
        | server, make every public_path() call use public_html so product,
        | category and admin images are uploaded, checked and deleted from
        | the same publicly accessible location.
        |
        | The directory check keeps local development unchanged when the
        | sibling public_html directory does not exist.
        */
        $cpanelPublicPath = base_path('../public_html');

        if (is_dir($cpanelPublicPath)) {
            $this->app->usePublicPath($cpanelPublicPath);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
