<?php

namespace App\Repositories;

use App\Models\EmploymentType;
use App\Repositories\Interfaces\EmploymentTypeRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EmploymentTypeRepository implements EmploymentTypeRepositoryInterface
{
    public function getAllEmploymentTypes(): Collection
    {
        return EmploymentType::all();
    }
}