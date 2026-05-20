<?php
namespace App\Repositories\Interfaces;
use App\Models\Designation;
use Illuminate\Database\Eloquent\Collection;

interface DesignationRepositoryInterface
{
    public function getAllDesignations(): Collection;
}