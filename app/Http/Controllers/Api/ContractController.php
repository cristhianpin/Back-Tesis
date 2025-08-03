<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Services\Contract\ContractService;
use App\Services\Contract\IndexService;
use Illuminate\Http\Request;

class ContractController extends RestController
{
    public function index(): IndexService
    {
        return new IndexService();
    }

    public function contractCourse(Request $request): ContractService
    {
        return new ContractService($request->all());
    }
}
