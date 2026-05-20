<?php

namespace App\Repositories;
use App\Models\Designation;
use App\Repositories\Interfaces\DesignationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class DesignationRepository implements DesignationRepositoryInterface
{
    public function getAllDesignations(): Collection
    {
        return Designation::all();
    }
}