<?php
namespace App\Providers;

use App\Models\Spin;
use App\Services\SpinService;
use Illuminate\Support\ServiceProvider;

class SpinServiceProvider extends ServiceProvider
{
    /**
     * Register any application Services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Boot the authentication Services for the application.
     *
     * @return void
     */
    public function boot()
    {
        $this->app->singleton(SpinService::class, function ($app) {
            return new SpinService($app->make(Spin::class));
        });
    }

}
