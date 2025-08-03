<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Http\Requests\UserDetail\CreateRequest;
use App\Http\Requests\UserDetail\FindRequest;
use App\Http\Requests\UserDetail\UpdateRequest;
use App\Services\UserDetail\CreateService;
use App\Services\UserDetail\DeleteService;
use App\Services\UserDetail\FindService;
use App\Services\UserDetail\IndexService;
use App\Services\UserDetail\StudentService;
use App\Services\UserDetail\UpdateService;

class UserDetailController extends RestController
{
    public function index(): IndexService
    {
        return new IndexService();
    }

    public function student(): StudentService
    {
        return new StudentService();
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
