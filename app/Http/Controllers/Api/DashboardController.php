<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Services\Dashboard\DataService;
use Illuminate\Http\Request;

class DashboardController extends RestController
{
    public function index(Request $request): DataService
    {
        return new DataService($request->all());
    }
}
