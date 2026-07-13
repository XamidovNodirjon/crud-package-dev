<?php

namespace App\Services;

use App\Models\City;

class CityService
{
    public function getAll()
    {
        return City::all();
    }

    public function create(array $data)
    {
        return City::create($data);
    }

    public function findById($id)
    {
        return City::findOrFail($id);
    }

    public function update($id, array $data)
    {
        $model = $this->findById($id);
        $model->update($data);
        return $model;
    }

    public function delete($id)
    {
        return $this->findById($id)->delete();
    }
}