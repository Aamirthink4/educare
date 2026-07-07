<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\StudyAbroadCountry;
use Illuminate\Support\Facades\View;
use App\Models\Service;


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
    public function boot()
    {
        View::composer('frontend.layouts.*', function ($view) {

            $studyCountries = StudyAbroadCountry::where('status', 1)
                ->orderBy('title', 'ASC')
                ->take(10)
                ->get();

            $services = Service::where('status', 1)
                ->orderBy('title', 'ASC')
                ->get();

            // $settings = Setting::first(); // single-row table

            $view->with(compact(
                'studyCountries',
                'services'
            ));
        });
    }

}
