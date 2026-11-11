<?php 

namespace App\Providers;

#use App\User;
use Auth;
use App\Auth\GsbaseUserProvider;
use Illuminate\Support\ServiceProvider;

class GsbaseAuthProvider extends ServiceProvider {

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
	/*
    public function boot()
    {
        $this->app['auth']->extend('gsbase',function()
        {
            return new GsbaseUserProvider(new User);
        });
    }
	*/

	public function boot()
    {
        $this->app['auth']->provider('gsbase',function()
        {
			return new GsbaseUserProvider();

        });
    }
	

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }


}