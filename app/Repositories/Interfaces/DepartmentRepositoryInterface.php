<?php
namespace App\Repositories\Interfaces;
use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;

interface DepartmentRepositoryInterface
{
    public function getAllDepartments(): Collection;
}