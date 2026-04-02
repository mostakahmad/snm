<?php

namespace App\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $modulesPath = app_path('Modules');

        if (! File::exists($modulesPath)) {
            return;
        }

        $moduleDirs = collect(File::directories($modulesPath))
            ->map(fn (string $path) => basename($path))
            ->values();

        foreach ($moduleDirs as $module) {
            $webRoutes = app_path("Modules/{$module}/Routes/web.php");
            if (File::exists($webRoutes)) {
                Route::middleware('web')->group($webRoutes);
            }

            $viewsPath = app_path("Modules/{$module}/Views");
            if (File::isDirectory($viewsPath)) {
                $this->loadViewsFrom($viewsPath, strtolower($module));
            }

            $migrationsPath = app_path("Modules/{$module}/Database/migrations");
            if (File::isDirectory($migrationsPath)) {
                $this->loadMigrationsFrom($migrationsPath);
            }
        }
    }
}

