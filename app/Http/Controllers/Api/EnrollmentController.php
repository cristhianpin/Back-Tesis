<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Http\Requests\Enrollment\CreateRequest;
use App\Http\Requests\Enrollment\FindRequest;
use App\Http\Requests\Enrollment\UpdateRequest;
use App\Services\Enrollment\CreateService;
use App\Services\Enrollment\FindService;
use App\Services\Enrollment\IndexService;
use App\Services\Enrollment\UpdateService;

class EnrollmentController extends RestController
{
    public function index(): IndexService
    {
        return new IndexService();
    }

    public function create(CreateRequest $request): CreateService
    {
        return new CreateService($request->all());
    }

    public function find(FindRequest $request): FindService
    {
        return new FindService($request);
    }

    public function update(UpdateRequest $request): UpdateService
    {
        return new UpdateService($request->all());
    }
}
