<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthUserService;
use App\Services\Auth\LoginAdmin;
use App\Services\Auth\LogoutService;


class AuthController extends RestController
{
    public function loginAdmin(LoginRequest $request): LoginAdmin
    {
        return new LoginAdmin($request->validated());
    }

    public function logout(): LogoutService
    {
        return new LogoutService();
    }

    public function auth(): AuthUserService
    {
        return new AuthUserService();
    }
}
