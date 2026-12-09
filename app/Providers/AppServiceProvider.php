<?php

namespace App\Providers;
use App\Models\Organization;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        app('router')->aliasMiddleware('permission', \App\Http\Middleware\CheckPermission::class);

        $org = Organization::select(
            'name',
            'organization_logo_name',
            'organization_picture',
        )->first();

        Paginator::useBootstrap();
        View::share('orgName', $org?->name ?? 'Organization Name');
        View::share('orgLogo', $org?->organization_logo_name ?? 'ORG');
        View::share('orgPicture', $org?->organization_picture);
    }
}
