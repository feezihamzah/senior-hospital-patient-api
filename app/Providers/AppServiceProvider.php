<?php

namespace App\Providers;

use App\Models\Patient;
use App\Policies\PatientPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Patient::class, PatientPolicy::class);

        Route::bind('patient', function ($value) {
            return Patient::withTrashed()->findOrFail($value);
        });
    }
}