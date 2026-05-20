<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploymentType extends Model
{
    protected $fillable = ['employee_type'];
    
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
