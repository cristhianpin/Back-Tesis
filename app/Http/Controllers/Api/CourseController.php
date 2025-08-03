<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Http\Requests\Course\CreateRequest;
use App\Http\Requests\Course\FindRequest;
use App\Http\Requests\Course\UpdateRequest;
use App\Services\Course\CreateService;
use App\Services\Course\DeleteService;
use App\Services\Course\FindService;
use App\Services\Course\IndexService;
use App\Services\Course\UpdateService;

class CourseController extends RestController
{
    public function index(): IndexService
    {
        return new IndexService();
    }

    public function find(FindRequest $request): FindService
    {
        return new FindService($request);
    }

    public function create(CreateRequest $request): CreateService
    {
        return new CreateService($request->all());
    }

    public function update(UpdateRequest $request): UpdateService
    {
        return new UpdateService($request->all());
    }

    public function delete(FindRequest $request): DeleteService
    {
        return new DeleteService($request);
    }
}
