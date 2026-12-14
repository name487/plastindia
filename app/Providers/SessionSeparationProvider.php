<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Request;

class SessionSeparationProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind a listener that will modify session config on request
        $this->app->beforeResolving('session', function () {
            if ($this->app->runningInConsole()) {
                return;
            }

            $request = $this->app->make(Request::class);
            if ($this->isAdminPath($request->path())) {
                $this->app['config']['session.cookie'] = $this->app['config']['session.admin_cookie'];
            }
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Also handle in boot phase for any edge cases
        if (!$this->app->runningInConsole()) {
            $request = $this->app->make('request');
            if ($this->isAdminPath($request->path())) {
                $this->app['config']['session.cookie'] = $this->app['config']['session.admin_cookie'];
            }
        }
    }

    /**
     * Check if the current request path is for admin.
     */
    private function isAdminPath(string $path): bool
    {
        return str_starts_with($path, 'admin/') || $path === 'admin';
    }
}
