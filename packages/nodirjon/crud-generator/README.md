# nodirjon/crud-generator

[![Latest Version on Packagist](https://img.shields.io/packagist/v/nodirjon/crud-generator.svg?style=flat-square)](https://packagist.org/packages/nodirjon/crud-generator)
[![Total Downloads](https://img.shields.io/packagist/dt/nodirjon/crud-generator.svg?style=flat-square)](https://packagist.org/packages/nodirjon/crud-generator)
[![License](https://img.shields.io/packagist/l/nodirjon/crud-generator.svg?style=flat-square)](LICENSE)

A powerful Laravel CRUD generator that scaffolds a complete layered architecture from a single Artisan command — **Controller → Service → Repository → DTO → Requests** — with automatic image/video upload handling.

---

## Features

- ✅ Generates **Controller**, **Service**, **Repository**, **DTO**, **StoreRequest**, **UpdateRequest** in one command
- ✅ Reads model `$fillable` fields automatically and generates proper validation rules
- ✅ **Auto-detects file/media fields** (`image`, `photo`, `video`, `avatar`, `cover`, `thumbnail`, `file`, `media`, `attachment`, `banner`, `poster`) and:
  - Adds `nullable|file|mimes:...` validation rules
  - Stores files in `storage/app/public/{model}/{id}/` folder
  - **Deletes old files** on update (no storage pollution)
  - **Deletes all files and the folder** on delete
- ✅ Consistent method names across all layers (`getAll`, `findById`, `create`, `update`, `delete`)
- ✅ Supports Laravel 10, 11, and 12
- ✅ Auto-registered via Laravel Package Discovery (no manual config needed)

---

## Requirements

- PHP >= 8.2
- Laravel >= 10.x

---

## Installation

```bash
composer require nodirjon/crud-generator
```

The package is auto-discovered by Laravel — no need to add anything to `config/app.php`.

---

## Usage

### 1. Create your Model and Migration

```bash
php artisan make:model Post -m
```

Add your fields to the migration and run it:

```bash
php artisan migrate
```

Define `$fillable` in your model:

```php
// app/Models/Post.php
protected $fillable = ['title', 'body', 'cover_image', 'video'];
```

### 2. Generate CRUD

```bash
php artisan make:crud Post
```

**Output:**
```
Created: app/Http/Controllers/PostController.php
Created: app/Http/Requests/Post/StorePostRequest.php
Created: app/Http/Requests/Post/UpdatePostRequest.php
Created: app/Services/PostService.php
Created: app/Repositories/PostRepository.php
Created: app/DTO/PostDTO.php
CRUD for Post generated successfully!
  File fields detected: cover_image, video
  Files will be stored in: storage/app/public/post/{id}/
```

### 3. Register the route

```php
// routes/api.php
Route::apiResource('posts', PostController::class);
```

### 4. Link storage (first time only)

```bash
php artisan storage:link
```

---

## Generated File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── PostController.php       # index, store, show, update, destroy
│   └── Requests/
│       └── Post/
│           ├── StorePostRequest.php  # validation rules (auto-generated)
│           └── UpdatePostRequest.php
├── Services/
│   └── PostService.php              # business logic + file handling
├── Repositories/
│   └── PostRepository.php           # database queries
└── DTO/
    └── PostDTO.php                  # data transfer object
```

---

## File Upload Behavior

When a model has fields containing file-related keywords (`image`, `photo`, `video`, `avatar`, `cover`, `thumbnail`, `file`, `media`, `attachment`, `banner`, `poster`), the generator automatically:

| Action | Behavior |
|--------|----------|
| **Create** | Uploads file → `storage/public/{model}/tmp/` → moves to `{model}/{id}/` after creation |
| **Update** | Deletes old file → uploads new file to `{model}/{id}/` |
| **Delete** | Deletes all files and removes the `{model}/{id}/` directory |

### Storage path example
```
storage/app/public/
└── post/
    └── 42/
        ├── cover_image_xR3kL2.jpg
        └── video_pQ7mN9.mp4
```

Public URL:
```
/storage/post/42/cover_image_xR3kL2.jpg
```

---

## Auto-detected File Field Keywords

The command detects the following keywords (case-insensitive, anywhere in the field name):

`image` · `photo` · `video` · `avatar` · `cover` · `thumbnail` · `file` · `media` · `attachment` · `banner` · `poster`

Examples: `profile_photo`, `cover_image`, `intro_video`, `user_avatar` are all detected automatically.

---

## Customization

After generation, you can freely customize any generated file. The service's `$fileFields` and `$folder` properties can be modified:

```php
// app/Services/PostService.php
protected string $folder = 'posts';           // change storage folder name
protected array $fileFields = ['cover_image']; // add/remove file fields
```

---

## License

MIT — see [LICENSE](LICENSE) for details.
