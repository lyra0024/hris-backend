<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;
use App\Services\ProfilePhotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class EmployeeController extends Controller
{
    protected $employeeRepository;

    protected ProfilePhotoService $profilePhotoService;

    public function __construct(
        EmployeeRepositoryInterface $employeeRepository,
        ProfilePhotoService $profilePhotoService
    ) {
        $this->employeeRepository = $employeeRepository;
        $this->profilePhotoService = $profilePhotoService;
    }

    public function index(Request $request)
    {
        try {
            $employees = $this->employeeRepository->getAllEmployees($request->all());

            return response()->json([
                'success' => true,
                'data' => $employees,
            ]);
        } catch (\Exception $error) {
            Log::error('Failed to fetch employees', [
                'error' => $error->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch employees',
            ], 500);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:employees,email',
                'phone_number' => 'required|string|max:20',
                'gender' => 'required|in:male,female,other',
                'date_of_birth' => 'required|date',
                'department_id' => 'required|exists:departments,id',
                'designation_id' => 'required|exists:designations,id',
                'employment_type_id' => 'required|exists:employment_types,id',
                'joining_date' => 'required|date',
                'status' => 'required|in:active,inactive,probation,resigned',
                'profile_photo' => 'nullable|string',
                'address' => 'nullable|string',
                'emergency_contact_name' => 'nullable|string|max:255',
                'emergency_contact_number' => 'nullable|string|max:20',
            ]);

            $validated['profile_photo'] = $this->profilePhotoService->store(
                $request->input('profile_photo'),
                $request->file('profile_photo')
            );

            
            $employee = $this->employeeRepository->createEmployee($validated);
            
            $employee_number = 'EMP-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT);

            $employee = $this->employeeRepository->updateEmployee($employee->id, [
                'employee_number' => $employee_number,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Employee created successfully',
                'data' => $employee,
            ], 201);
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => ['profile_photo' => [$e->getMessage()]],
            ], 422);
        } catch (\Exception $error) {
            DB::rollBack();

            Log::error('Employee creation failed', [
                'error' => $error->getMessage(),
                'input' => $request->except(['profile_photo']),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create employee',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $employee = $this->employeeRepository->getEmployeeById($id);

            return response()->json([
                'success' => true,
                'data' => $employee,
            ]);
        } catch (\Exception $error) {
            return response()->json([
                'success' => false,
                'message' => 'Employee not found',
            ], 404);
        }
    }

    public function update(Request $request, string $id)
    {
        DB::beginTransaction();
        try {
            $employee = $this->employeeRepository->getEmployeeById($id);

            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:employees,email,' . $id,
                'phone_number' => 'required|string|max:20',
                'gender' => 'required|in:male,female,other',
                'date_of_birth' => 'required|date',
                'department_id' => 'required|exists:departments,id',
                'designation_id' => 'required|exists:designations,id',
                'employment_type_id' => 'required|exists:employment_types,id',
                'joining_date' => 'required|date',
                'status' => 'required|in:active,inactive,probation,resigned',
                'profile_photo' => 'nullable|string',
                'address' => 'required|string',
                'emergency_contact_name' => 'required|string|max:255',
                'emergency_contact_number' => 'required|string|max:20',
            ]);

            $validated['profile_photo'] = $this->profilePhotoService->store(
                $request->input('profile_photo'),
                $request->file('profile_photo'),
                $employee->getRawOriginal('profile_photo')
            );

            $employee = $this->employeeRepository->updateEmployee($id, $validated);
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Employee updated successfully',
                'data' => $employee,
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'errors' => ['profile_photo' => [$e->getMessage()]],
            ], 422);
        } catch (\Exception $error) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to update employee',
                'error' => $error->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $employee = $this->employeeRepository->getEmployeeById($id);
            $photoPath = $employee->getRawOriginal('profile_photo');

            $this->employeeRepository->deleteEmployee($id);
            $this->profilePhotoService->delete($photoPath);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Employee deleted successfully',
            ]);
        } catch (\Exception $error) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete employee',
            ], 500);
        }
    }

}
