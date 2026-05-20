<?php
namespace App\Repositories\Interfaces;
use App\Models\EmploymentType;
use Illuminate\Database\Eloquent\Collection;

interface EmploymentTypeRepositoryInterface
{
    public function getAllEmploymentTypes(): Collection;
}