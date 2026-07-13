<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CityService;
use App\Http\Requests\CityRequest;

class CityController extends Controller
{
    protected $CityService;

    public function __construct(CityService $CityService)
    {
        $this->CityService = $CityService;
    }

    public function index()
    {
        return $this->CityService->getAll();
    }

    public function store(CityRequest $request)
    {
        return $this->CityService->create($request->validated());
    }
}