<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Repositories\Interfaces\EmploymentTypeRepositoryInterface;

class EmploymentTypeController extends Controller
{
    protected $employmentTypeRepository;

    public function __construct(EmploymentTypeRepositoryInterface $employmentTypeRepository)
    {
        $this->employmentTypeRepository = $employmentTypeRepository;
    }

    public function index()
    {
        return ApiResponse::success(
            $this->employmentTypeRepository->getAllEmploymentTypes()
        );
    }
}
