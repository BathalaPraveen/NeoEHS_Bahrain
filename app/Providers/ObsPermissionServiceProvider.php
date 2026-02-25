<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ObsPermissionServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('obsPermission', function ($app) {
            return [
                'view_supadmin' => [1],
                'view_ad' => [7],
                'view_assigner' => [5],
                'listadd' => [2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
                'view_filter' => [2, 6, 7, 8, 9, 10, 11],
                'fix' => [3],
                'plant_head' => [2],
                'eps_man' => [10],
                'approve' => [6], // EPC E&S Manager
                'approve_final' => [8], // EPC E&S Manager
                'user'=>[9],
                // Log
                'view_approval_log' => [2, 6, 7, 8],
                'view_approve_final_log' => [2, 6, 7, 8],
                'view_action_log' => [2, 6, 7, 8],
            ];
        });

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
