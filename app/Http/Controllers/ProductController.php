<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    protected $ProductService;

    public function __construct(ProductService $ProductService)
    {
        $this->ProductService = $ProductService;
    }

    public function index()
    {
        return $this->ProductService->getAll();
    }

    public function store(ProductRequest $request)
    {
        return $this->ProductService->create($request->only({StoreFields}));
    }

    public function show($id)
    {
        return $this->ProductService->findById($id);
    }

    public function update($id, ProductRequest $request)
    {
        return $this->ProductService->update($id, $request->only({StoreFields}));
    }

    public function destroy($id)
    {
        return $this->ProductService->delete($id);
    }
}