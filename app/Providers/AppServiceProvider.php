<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Two\EipcProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;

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
        $socialite = $this->app->make('Laravel\Socialite\Contracts\Factory');
        $socialite->extend(
            'eipc',
            function ($app) use ($socialite) {
                $config = $app['config']['services.eipc'];
                return $socialite->buildProvider(EipcProvider::class, $config);
            }
        );
        Paginator::useBootstrap();
        Blade::directive('format_date', function (string $expression) {
            return "<?php echo ($expression)->format('d-m-Y'); ?>";
        });
    }
    // private function bootEipcSocialite()
    // {
    //     $socialite = $this->app->make('Laravel\Socialite\Contracts\Factory');
    //     $socialite->extend(
    //         'eipc',
    //         function ($app) use ($socialite) {
    //             $config = $app['config']['services.eipc'];
    //             return $socialite->buildProvider(EipcProvider::class, $config);
    //         }
    //     );
    // }
}
