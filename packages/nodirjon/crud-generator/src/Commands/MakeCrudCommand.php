<?php

namespace Nodirjon\CrudGenerator\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeCrudCommand extends Command
{
    protected $signature = 'make:crud {name}';
    protected $description = 'Generate full CRUD (Controller, DTO, Repository, Service, Requests)';

    // File/media field keywords detector
    protected array $fileKeywords = ['image', 'photo', 'video', 'avatar', 'cover', 'thumbnail', 'file', 'media', 'attachment', 'banner', 'poster'];

    public function handle()
    {
        $name = $this->argument('name');
        $modelClass = "App\\Models\\{$name}";
        $fields = class_exists($modelClass) ? (new $modelClass())->getFillable() : [];

        $storeRules  = "";
        $updateRules = "";
        $dtoProps    = "";
        $dtoAssign   = "";
        $fileFields  = [];

        foreach ($fields as $field) {
            $isFile = $this->isFileField($field);

            if ($isFile) {
                // File fields: nullable string in DTO, file validation in request
                $storeRules  .= "'{$field}' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:51200',\n            ";
                $updateRules .= "'{$field}' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,mp4,mov,avi|max:51200',\n            ";
                $dtoProps    .= "public mixed \${$field} = null,\n        ";
                $dtoAssign   .= "\$request->file('{$field}'),\n            ";
                $fileFields[] = $field;
            } else {
                $storeRules  .= "'{$field}' => 'required',\n            ";
                $updateRules .= "'{$field}' => 'sometimes|required',\n            ";
                $dtoProps    .= "public ?string \${$field} = null,\n        ";
                $dtoAssign   .= "\$request->{$field},\n            ";
            }
        }

        // Build {FileFields} placeholder: comma-separated list of file field names
        $fileFieldsList = empty($fileFields) ? '' : implode(',', $fileFields);

        $files = [
            'controller' => ['stub' => 'controller.stub', 'path' => app_path("Http/Controllers/{$name}Controller.php")],
            'store_req'  => ['stub' => 'store_request.stub', 'path' => app_path("Http/Requests/{$name}/Store{$name}Request.php")],
            'update_req' => ['stub' => 'update_request.stub', 'path' => app_path("Http/Requests/{$name}/Update{$name}Request.php")],
            'service'    => ['stub' => 'service.stub', 'path' => app_path("Services/{$name}Service.php")],
            'repository' => ['stub' => 'repository.stub', 'path' => app_path("Repositories/{$name}Repository.php")],
            'dto'        => ['stub' => 'dto.stub', 'path' => app_path("DTO/{$name}DTO.php")],
        ];

        foreach ($files as $type => $file) {
            $this->createFile($file, $name, $storeRules, $updateRules, $dtoProps, $dtoAssign, $fileFieldsList, $type);
        }

        $this->info("CRUD for {$name} generated successfully!");
        if (!empty($fileFields)) {
            $this->comment("  File fields detected: " . implode(', ', $fileFields));
            $this->comment("  Files will be stored in: storage/app/public/{$name}/{id}/");
        }
    }

    protected function isFileField(string $field): bool
    {
        $fieldLower = strtolower($field);
        foreach ($this->fileKeywords as $keyword) {
            if (str_contains($fieldLower, $keyword)) {
                return true;
            }
        }
        return false;
    }

    protected function createFile($file, $name, $storeRules, $updateRules, $dtoProps, $dtoAssign, $fileFieldsList, $type)
    {
        $targetPath = $file['path'];
        if (!File::exists(dirname($targetPath))) {
            File::makeDirectory(dirname($targetPath), 0755, true);
        }

        $content = File::get(dirname(__DIR__) . '/Stubs/' . $file['stub']);

        $rules = ($type === 'update_req') ? $updateRules : $storeRules;

        // Build PHP array string for {FileFieldsArray} placeholder: ['field1','field2']
        $fileFieldsArray = empty($fileFieldsList)
            ? ''
            : "'" . implode("', '", explode(',', $fileFieldsList)) . "'";

        $modelNameLower = strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $name));

        $content = str_replace(
            ['{ModelName}', '{ModelNameLower}', '{ValidationRules}', '{DtoProperties}', '{DtoAssignments}', '{FileFields}', '{FileFieldsArray}'],
            [$name, $modelNameLower, $rules, $dtoProps, $dtoAssign, $fileFieldsList, $fileFieldsArray],
            $content
        );

        File::put($targetPath, $content);
        $this->comment("Created: {$targetPath}");
    }
}