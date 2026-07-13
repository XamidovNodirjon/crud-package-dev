<?php

namespace App\Http\Controllers;

use App\Services\TelegramUserService;
use App\Http\Requests\TelegramUser\StoreTelegramUserRequest;
use App\Http\Requests\TelegramUser\UpdateTelegramUserRequest;
use App\DTO\TelegramUserDTO;

class TelegramUserController extends Controller
{
    protected $TelegramUserService;

    public function __construct(TelegramUserService $TelegramUserService)
    {
        $this->TelegramUserService = $TelegramUserService;
    }

    public function index()
    {
        return $this->TelegramUserService->getAll();
    }

    public function store(StoreTelegramUserRequest $request)
    {
        return $this->TelegramUserService->create(TelegramUserDTO::fromRequest($request));
    }

    public function show($id)
    {
        return $this->TelegramUserService->findById($id);
    }

    public function update($id, UpdateTelegramUserRequest $request)
    {
        return $this->TelegramUserService->update($id, TelegramUserDTO::fromRequest($request));
    }

    public function destroy($id)
    {
        return $this->TelegramUserService->delete($id);
    }
}