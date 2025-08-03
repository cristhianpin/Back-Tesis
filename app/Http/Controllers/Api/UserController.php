<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Http\Requests\User\FindRequest;
use App\Http\Requests\User\ResetPasswordRequest;
use App\Services\User\FindService;
use App\Services\User\ResetPasswordService;

class UserController extends RestController
{
    public function find(FindRequest $request): FindService
    {
        return new FindService($request);
    }

    public function resetPassword(ResetPasswordRequest $request): ResetPasswordService
    {
        return new ResetPasswordService($request);
    }
}
