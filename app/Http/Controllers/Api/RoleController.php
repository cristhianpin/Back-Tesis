<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Services\Role\IndexService;

class RoleController extends RestController
{
    public function index(): IndexService
    {
        return new IndexService();
    }
}
