<?php

namespace App\Providers;
use App\Repositories\EmployeeRepository;
use App\Repositories\EmploymentTypeRepository;
use App\Repositories\DesignationRepository;
use App\Repositories\DepartmentRepository;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;
use App\Repositories\Interfaces\EmploymentTypeRepositoryInterface;
use App\Repositories\Interfaces\DesignationRepositoryInterface;
use App\Repositories\Interfaces\DepartmentRepositoryInterface;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(EmployeeRepositoryInterface::class,EmployeeRepository::class);
        $this->app->bind(EmploymentTypeRepositoryInterface::class,EmploymentTypeRepository::class);
        $this->app->bind(DesignationRepositoryInterface::class,DesignationRepository::class);
        $this->app->bind(DepartmentRepositoryInterface::class,DepartmentRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
