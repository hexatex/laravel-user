<?php

namespace Hexatex\LaravelUser;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Hexatex\LaravelUser\User\Contracts\User;
use Hexatex\LaravelUser\User\User as ConcreteUser;
use Illuminate\Database\Eloquent\Relations\Relation;


class LaravelUserServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function boot(): void
    {
        // $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'hexatex');
        // $this->loadViewsFrom(__DIR__.'/../resources/views', 'hexatex');
        // $this->loadRoutesFrom(__DIR__.'/routes.php');

        Relation::enforceMorphMap([
            'laravel-user' => ConcreteUser::class,
        ]);

        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../../../../database/migrations');
            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
            $this->bootForConsole();
        }

        //Passport::hashClientSecrets(); // Todo I cant get this to work
    }

    /**
     * Register any package services.
     *
     * @return void
     */
    public function register(): void
    {
        if ($this->app->environment('testing')) {
            $config = $this->app->make('config');
            $config->set('auth', array_merge(
                $config->get('auth', []),
                require __DIR__.'/../config/auth.testing.php'
            ));
        }

        $this->mergeConfigFrom(__DIR__.'/../../../../config/permission.php', 'permission');
        $this->mergeConfigFrom(__DIR__.'/../config/user.php', 'user');
        $this->app->bind(User::class, ConcreteUser::class);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }

    /**
     * Console-specific booting.
     *
     * @return void
     */
    protected function bootForConsole(): void
    {
        // Publishing the configuration file.
        $this->publishes([
            __DIR__ . '/../config/user.php' => config_path('user.php'),
        ], 'laravel-user.config');

        // Publishing the views.
        /*$this->publishes([
            __DIR__.'/../resources/views' => base_path('resources/views/vendor/hexatex'),
        ], 'laravel-user.views');*/

        // Publishing assets.
        /*$this->publishes([
            __DIR__.'/../resources/assets' => public_path('vendor/hexatex'),
        ], 'laravel-user.assets');*/

        // Publishing the translation files.
        /*$this->publishes([
            __DIR__.'/../resources/lang' => resource_path('lang/vendor/hexatex'),
        ], 'laravel-user.lang');*/

        // Registering package commands.
        // $this->commands([]);
    }
}
