<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Auth;
use App\Document;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('includes.sidebar', function($view){
			$user_id = Auth::user()->id;
			$query = Document::whereHas('user', function($q) use ($user_id){
				$q->where('parent_user', $user_id);
			})->where('status', 'unread')->count();
			$view->with('counts', [
				'unread_doc' => $query,
			]);
		});
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
