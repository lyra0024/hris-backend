<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function getAllEmployees(array $filters)
    {
        return Employee::with(['department', 'designation', 'employmentType'])
            ->when(! empty($filters['search']), function ($q) use ($filters) {
                $q->where(function ($sub) use ($filters) {
                    $sub->where('first_name', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('last_name', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('email', 'like', '%' . $filters['search'] . '%')
                        ->orWhere('employee_number', 'like', '%' . $filters['search'] . '%');
                });
            })
            ->when(! empty($filters['department_id']), fn ($q) => $q->where('department_id', $filters['department_id']))
            ->when(! empty($filters['designation_id']), fn ($q) => $q->where('designation_id', $filters['designation_id']))
            ->when(! empty($filters['employment_type_id']), fn ($q) => $q->where('employment_type_id', $filters['employment_type_id']))
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->latest()
            ->paginate(10);
    }

    public function createEmployee(array $data): Employee
    {
        return Employee::create($data);
    }

    public function getEmployeeById($id): Employee
    {
        return Employee::with(['department', 'designation', 'employmentType'])->findOrFail($id);
    }

    public function updateEmployee($id, array $data): Employee
    {
        $employee = Employee::findOrFail($id);
        $employee->update($data);

        return $employee->load(['department', 'designation', 'employmentType']);
    }

    public function deleteEmployee($id): bool
    {
        $employee = Employee::findOrFail($id);

        return $employee->delete();
    }
}
