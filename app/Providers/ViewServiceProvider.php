<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Modules\Internship\Models\InternshipApplication;

class ViewServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Share pending applications count to sidebar
        View::composer('template.admin.sidebar-menu', function ($view) {
            $pendingApplicationsCount = 0;
            
            if (auth()->check() && auth()->user()->can('manage-applications')) {
                $pendingApplicationsCount = InternshipApplication::where('status', 'pending')->count();
            }
            
            $view->with('pendingApplicationsCount', $pendingApplicationsCount);
        });
    }
}
