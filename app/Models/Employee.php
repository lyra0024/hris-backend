<?php

namespace App\Models;

use App\Services\ProfilePhotoService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtolower(trim($value)),
        );
    }

    protected $fillable = [
        'first_name',
        'last_name',
        'employee_number',
        'email',
        'phone_number',
        'date_of_birth',
        'gender',
        'department_id',
        'designation_id',
        'employment_type_id',
        'joining_date',
        'status',
        'profile_photo',
        'address',
        'emergency_contact_name',
        'emergency_contact_number',
    ];

    protected function profilePhoto(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => app(ProfilePhotoService::class)->url($value),
        );
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class);
    }
}
