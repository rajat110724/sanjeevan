<?php

namespace App\Services;

use App\Models\DrawingImage;
use App\Repositories\DrawingRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Session;

class DrawingService
{
    protected DrawingRepository $repository;

    public function __construct(DrawingRepository $repository)
    {
        $this->repository = $repository;
    }

    public function list(string $moduleName, int $referenceId)
    {
        return $this->repository->findByModule($moduleName, $referenceId);
    }

    public function find(int $id): ?DrawingImage
    {
        return $this->repository->find($id);
    }

    /**
     * Persist a drawing from base64 image + Fabric.js JSON.
     * Files are stored under public/uploads/drawings/{mrdno}/.
     */
    public function save(array $payload): DrawingImage
    {
        $userId = (int) Session::get('UserId', 0);
        $mrdNo = (int) $payload['reference_id'];
        $imagePath = $this->storeBase64Image($payload['image_base64'] ?? null, $mrdNo);
        $width = (int) ($payload['image_width'] ?? 0);
        $height = (int) ($payload['image_height'] ?? 0);

        return $this->repository->create([
            'module_name' => $payload['module_name'],
            'reference_id' => $mrdNo,
            'title' => $payload['title'] ?? null,
            'image_path' => $imagePath,
            'canvas_json' => $payload['canvas_json'] ?? null,
            'image_width' => $width ?: null,
            'image_height' => $height ?: null,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);
    }

    /**
     * Update an existing drawing (replace image + JSON).
     */
    public function update(DrawingImage $drawing, array $payload): DrawingImage
    {
        $userId = (int) Session::get('UserId', 0);
        $mrdNo = (int) $drawing->reference_id;

        if (!empty($payload['image_base64'])) {
            $this->deleteStoredImage($drawing->image_path);
            $drawing->image_path = $this->storeBase64Image($payload['image_base64'], $mrdNo);
        }

        return $this->repository->update($drawing, [
            'title' => array_key_exists('title', $payload) ? $payload['title'] : $drawing->title,
            'canvas_json' => array_key_exists('canvas_json', $payload) ? $payload['canvas_json'] : $drawing->canvas_json,
            'image_width' => isset($payload['image_width']) ? (int) $payload['image_width'] : $drawing->image_width,
            'image_height' => isset($payload['image_height']) ? (int) $payload['image_height'] : $drawing->image_height,
            'updated_by' => $userId,
        ]);
    }

    public function delete(DrawingImage $drawing): bool
    {
        $this->deleteStoredImage($drawing->image_path);

        return $this->repository->delete($drawing);
    }

    /**
     * Store an uploaded background image under public/uploads/drawings/{mrdno}/.
     */
    public function storeUpload(UploadedFile $file, ?int $mrdNo = null): string
    {
        $folder = $this->mrdFolder($mrdNo);
        $this->ensureDrawingsDirectory($mrdNo);

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'bg_' . date('YmdHis') . '_' . Str::random(12) . '.' . $extension;
        $relative = $folder . '/' . $filename;
        $absolute = public_path($relative);

        File::put($absolute, file_get_contents($file->getRealPath()));

        return $relative;
    }

    /**
     * Resolve absolute filesystem path for a stored relative path.
     * Supports new public/uploads paths and legacy storage/app/public paths.
     */
    public function resolveAbsolutePath(?string $relativePath): ?string
    {
        if (empty($relativePath)) {
            return null;
        }

        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');

        $candidates = [
            public_path($relativePath),
            public_path('uploads/' . $relativePath),
            storage_path('app/public/' . $relativePath),
            storage_path('app/' . $relativePath),
        ];

        // Legacy: drawings/1/file.png may live in storage/app/public/drawings/...
        if (str_starts_with($relativePath, 'drawings/')) {
            $candidates[] = storage_path('app/public/' . $relativePath);
            $candidates[] = public_path('storage/' . $relativePath);
        }

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Public URL for a relative drawing path (no storage:link required).
     */
    public function publicUrl(?string $relativePath): ?string
    {
        if (empty($relativePath)) {
            return null;
        }

        $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');

        // New files under public/uploads/...
        if (str_starts_with($relativePath, 'uploads/')) {
            return url($relativePath);
        }

        // If file already exists under public/uploads/drawings (migrated)
        if (is_file(public_path('uploads/' . $relativePath))) {
            return url('uploads/' . $relativePath);
        }

        // If symlink/public storage works
        if (is_file(public_path('storage/' . $relativePath))) {
            return url('storage/' . $relativePath);
        }

        // Fallback: still return uploads URL for drawings/* style paths
        if (str_starts_with($relativePath, 'drawings/')) {
            return url('uploads/' . $relativePath);
        }

        return url($relativePath);
    }

    protected function storeBase64Image(?string $base64, ?int $mrdNo = null): ?string
    {
        if (empty($base64)) {
            return null;
        }

        if (preg_match('/^data:image\/(\w+);base64,/', $base64, $matches)) {
            $extension = strtolower($matches[1]);
            if ($extension === 'jpeg') {
                $extension = 'jpg';
            }
            $base64 = substr($base64, strpos($base64, ',') + 1);
        } else {
            $extension = 'png';
        }

        if (!in_array($extension, ['png', 'jpg', 'jpeg', 'webp'], true)) {
            $extension = 'png';
        }

        $binary = base64_decode($base64, true);
        if ($binary === false) {
            throw new \InvalidArgumentException('Invalid base64 image data.');
        }

        $folder = $this->mrdFolder($mrdNo);
        $this->ensureDrawingsDirectory($mrdNo);

        $filename = 'draw_' . date('YmdHis') . '_' . Str::random(12) . '.' . $extension;
        $relative = $folder . '/' . $filename;
        File::put(public_path($relative), $binary);

        return $relative;
    }

    protected function deleteStoredImage(?string $path): void
    {
        $absolute = $this->resolveAbsolutePath($path);
        if ($absolute && is_file($absolute)) {
            @unlink($absolute);
        }
    }

    /**
     * public/uploads/drawings/{mrdno}
     */
    protected function mrdFolder(?int $mrdNo): string
    {
        if ($mrdNo && $mrdNo > 0) {
            return 'uploads/drawings/' . $mrdNo;
        }

        return 'uploads/drawings';
    }

    protected function ensureDrawingsDirectory(?int $mrdNo = null): void
    {
        $dir = public_path($this->mrdFolder($mrdNo));
        if (!is_dir($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
    }
}
