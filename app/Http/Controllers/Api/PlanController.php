<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Services\Plan\CreateService;
use App\Services\Plan\DeleteService;
use App\Services\Plan\IndexService;
use App\Services\Plan\UpdateService;
use Illuminate\Http\Request;

class PlanController extends RestController
{
    public function index(Request $request): IndexService
    {
        return new IndexService($request->get('courseId'));
    }

    public function create(Request $request): CreateService
    {
        return new CreateService($request->all());
    }

    public function update(Request $request): UpdateService
    {
        return new UpdateService($request->all());
    }

    public function delete(Request $request): DeleteService
    {
        return new DeleteService($request->get('planId'));
    }
}
