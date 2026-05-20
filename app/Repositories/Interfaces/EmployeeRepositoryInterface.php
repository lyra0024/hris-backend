<?php  
namespace App\Repositories\Interfaces;  
use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

interface EmployeeRepositoryInterface 
{    
    public function getAllEmployees(array $filters);      
    public function createEmployee(array $data) : Employee;
    public function getEmployeeById($id): Employee;
    public function updateEmployee($id, array $data): Employee;
    public function deleteEmployee($id): bool;
}