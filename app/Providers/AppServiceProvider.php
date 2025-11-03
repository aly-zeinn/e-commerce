<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Slider;
use App\Models\Category;
use App\Models\Partner;
use App\Models\FeaturedOffer;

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
    public function boot(): void
    {
        View::composer('layout.master', function ($view) {
            $sliders = Slider::where('is_active', true)
                ->orderBy('order')
                ->get();
            $banners = \App\Models\Banner::where('is_active', true)
                ->orderBy('order')
                ->get()
                ->keyBy('position');
            $categories = Category::where('is_active', true)
                ->orderBy('order')
                ->get();
            $view->with('sliders', $sliders);
            $view->with('banners', $banners);
            $view->with('categories', $categories);
        });
        
        View::composer('welcome', function ($view) {
            $categories = Category::where('is_active', true)
                ->orderBy('order')
                ->get();
            $banners = \App\Models\Banner::where('is_active', true)
                ->orderBy('order')
                ->get()
                ->keyBy('position');
            $partners = Partner::where('is_active', true)
                ->orderBy('order')
                ->get();
            $featuredOffers = FeaturedOffer::where('is_active', true)
                ->orderBy('order')
                ->get()
                ->keyBy('position');
            $view->with('categories', $categories);
            $view->with('banners', $banners);
            $view->with('partners', $partners);
            $view->with('featuredOffers', $featuredOffers);
        });
    }
}
