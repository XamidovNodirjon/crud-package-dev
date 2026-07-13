<?php

namespace App\Repositories;

use App\Models\TelegramUser;
use App\DTO\TelegramUserDTO;

class TelegramUserRepository
{
    public function getAll()
    {
        return TelegramUser::all();
    }

    public function create(TelegramUserDTO $dto)
    {
        return TelegramUser::create((array) $dto);
    }

    /**
     * Create from a plain array (used when file paths are already resolved).
     */
    public function createFromArray(array $data)
    {
        return TelegramUser::create($data);
    }

    public function findById(int $id)
    {
        return TelegramUser::findOrFail($id);
    }

    public function update(int $id, TelegramUserDTO $dto)
    {
        $model = TelegramUser::findOrFail($id);
        $model->update(array_filter((array) $dto, fn($val) => !is_null($val)));
        return $model;
    }

    /**
     * Update from a plain array (used when file paths are already resolved).
     */
    public function updateFromArray(int $id, array $data)
    {
        $model = TelegramUser::findOrFail($id);
        $model->update($data);
        return $model->fresh();
    }

    public function delete(int $id)
    {
        return TelegramUser::findOrFail($id)->delete();
    }
}