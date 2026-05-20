<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Repositories\Interfaces\DesignationRepositoryInterface;

class DesignationController extends Controller
{
    protected $designationRepository;

    public function __construct(DesignationRepositoryInterface $designationRepository)
    {
        $this->designationRepository = $designationRepository;
    }

    public function index()
    {
        return ApiResponse::success(
            $this->designationRepository->getAllDesignations()
        );
    }
}
