<?php

namespace App\Providers;

use App\Livewire\Admin\CategoryTree;
use Carbon\Carbon;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Cashier;
use Livewire\Livewire;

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
        Carbon::setLocale(config('app.locale','fr'));
      //  Model::preventLazyLoading(!app()->environment('production'));
        $this->app->bind('TCG\Voyager\Models\Post', Post::class);
        Livewire::component('admin.category-tree', CategoryTree::class);

    }
}
