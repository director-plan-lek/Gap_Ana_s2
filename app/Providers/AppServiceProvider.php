<?php

namespace App\Providers;

use App\Models\College;
use App\Models\Department;
use App\Models\Program;
use App\Policies\CollegePolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\ProgramPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::policy(College::class, CollegePolicy::class);
        Gate::policy(Department::class, DepartmentPolicy::class);
        Gate::policy(Program::class, ProgramPolicy::class);
    }
}
