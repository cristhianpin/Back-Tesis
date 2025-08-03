<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\RestController;
use App\Services\Registration\ActiveCourseService;
use App\Services\Registration\CancelCourseService;
use App\Services\Registration\GetCoursesService;
use App\Services\Registration\RecommenderService;
use App\Services\Registration\SaveRegistrationService;
use Illuminate\Http\Request;

class RegistrationController extends RestController
{
    public function recommender(Request $request): RecommenderService
    {
        return new RecommenderService($request->all());
    }

    public function activeCourse(): ActiveCourseService
    {
        return new ActiveCourseService();
    }

    public function saveRegistration(Request $request): SaveRegistrationService
    {
        return new SaveRegistrationService($request->all());
    }

    public function getCoursesService(): GetCoursesService
    {
        return new GetCoursesService();
    }

    public function cancelCourse(Request $request): CancelCourseService
    {
        return new CancelCourseService($request->all());
    }
}
