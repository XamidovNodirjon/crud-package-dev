<?php

namespace App\Services;

use App\Repositories\TelegramUserRepository;
use App\DTO\TelegramUserDTO;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class TelegramUserService
{
    // Storage folder name for this model's media files
    protected string $folder = 'telegram-user';

    // File fields that should be stored in storage (auto-detected by make:crud)
    protected array $fileFields = ['photo'];

    public function __construct(
        protected TelegramUserRepository $repository
    ) {}

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function create(TelegramUserDTO $dto)
    {
        // Upload any file fields before creating the record
        $data = (array) $dto;

        foreach ($this->fileFields as $field) {
            if (!empty($data[$field]) && $data[$field] instanceof UploadedFile) {
                // Store in a temp folder; we'll move to {id}/ after we get the ID
                $data[$field] = $this->storeFile($data[$field], 'tmp');
            }
        }

        $model = $this->repository->createFromArray($data);

        // Move tmp files to proper {id}/ folder
        foreach ($this->fileFields as $field) {
            if (!empty($model->$field)) {
                $newPath = $this->moveTmpToIdFolder($model->$field, $model->id);
                $model->update([$field => $newPath]);
            }
        }

        return $model->fresh();
    }

    public function findById($id)
    {
        return $this->repository->findById($id);
    }

    public function update($id, TelegramUserDTO $dto)
    {
        $existing = $this->repository->findById($id);
        $data = array_filter((array) $dto, fn($val) => !is_null($val));

        // Handle file fields: delete old file, store new one
        foreach ($this->fileFields as $field) {
            if (isset($data[$field]) && $data[$field] instanceof UploadedFile) {
                // Delete old file if exists
                if (!empty($existing->$field)) {
                    $this->deleteFile($existing->$field);
                }
                // Store new file in {id}/ folder
                $data[$field] = $this->storeFile($data[$field], (string) $id);
            } else {
                // No new file uploaded — keep the existing path
                unset($data[$field]);
            }
        }

        return $this->repository->updateFromArray($id, $data);
    }

    public function delete($id)
    {
        $existing = $this->repository->findById($id);

        // Delete all associated media files before removing the record
        foreach ($this->fileFields as $field) {
            if (!empty($existing->$field)) {
                $this->deleteFile($existing->$field);
            }
        }

        // Remove the entire {id}/ folder if empty
        $folder = $this->folder . '/' . $id;
        if (Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->deleteDirectory($folder);
        }

        return $this->repository->delete($id);
    }

    // ─── File helpers ────────────────────────────────────────────────────────

    /**
     * Store an uploaded file under storage/app/public/{folder}/{subfolder}/
     * Returns the relative path (e.g. "users/5/photo.jpg")
     */
    protected function storeFile(UploadedFile $file, string $subfolder): string
    {
        return $file->store("{$this->folder}/{$subfolder}", 'public');
    }

    /**
     * Move a file from tmp/ to the proper {id}/ folder.
     * Returns the new relative path.
     */
    protected function moveTmpToIdFolder(string $tmpPath, int|string $id): string
    {
        $filename = basename($tmpPath);
        $newPath  = "{$this->folder}/{$id}/{$filename}";

        Storage::disk('public')->move($tmpPath, $newPath);

        return $newPath;
    }

    /**
     * Delete a stored file. Accepts the relative path returned by storeFile().
     */
    protected function deleteFile(string $path): void
    {
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}