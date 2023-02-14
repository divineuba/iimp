<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Department;
use App\Models\Devices;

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
        $setting = Setting::find(1);
        $departall = Department::get();
        $faculall = Devices::get();
        
        view()->share('setting', $setting);
        view()->share('departall', $departall);
        view()->share('faculall', $faculall);

    }
}
