<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Http\Requests\TablePreference\CreateRequest;
use App\Services\TablePreference\CreateService;
use App\Services\TablePreference\UpdateService;
use Illuminate\Http\Request;

class TablePreferenceController extends RestController
{
    public function create(CreateRequest $request): CreateService
    {
        return new CreateService($request);
    }

    public function update(Request $request): UpdateService
    {
        return new UpdateService($request);
    }
}
