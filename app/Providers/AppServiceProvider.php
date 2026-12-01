<?php

namespace App\Providers;
use Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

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

    //  assign different names because of different roles
    public function boot()
    {
              RateLimiter::for('unlimited', function ($request) {
        // Allow unlimited requests by returning a null Limit
        return Limit::none();
    });
        Route::resourceVerbs([
            'index' => 'mbindex','aindex','arindex','pindex', 'ddstatindex', 'ddcertiindex',
            'edit' => 'editverify', 
            'update' => 'updateverify',
            // 'store' => 'oldfilestore',
            // 'create' => 'oldfilecreate',
            'show'=> 'show1',
        ]);
        \DB::listen(function ($query) {
    \Log::info($query->time . ' milliseconds for ' . $query->sql);
});
    }
}
