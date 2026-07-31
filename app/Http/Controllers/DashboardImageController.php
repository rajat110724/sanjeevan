<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Session;

class DashboardImageController extends Controller
{
    private const META_FILE = 'dashboard_image.json';
    private const UPLOAD_DIR = 'uploads/dashboard';
    private const MAX_UPLOAD_KB = 8192;
    private const MAX_IMAGE_WIDTH = 1920;

    public function index()
    {
        return view('masters.dashboard-image', [
            'imageUrl' => dashboardImageUrl(),
            'updatedAt' => dashboardImageUpdatedAt(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:' . self::MAX_UPLOAD_KB,
        ]);

        $uploadDir = public_path(self::UPLOAD_DIR);
        if (!is_dir($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $meta = $this->readMeta();
        if (!empty($meta['filename'])) {
            $oldPath = $uploadDir . DIRECTORY_SEPARATOR . $meta['filename'];
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $file = $request->file('image');
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'dashboard_banner.' . $extension;
        $savedPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
        $file->move($uploadDir, $filename);
        $this->optimizeUploadedImage($savedPath, $extension);

        $this->writeMeta([
            'filename' => $filename,
            'updated_at' => now()->format('d/m/Y H:i'),
            'updated_by' => Session::get('UserId'),
            'bg_color' => $this->detectImageEdgeColor($savedPath),
        ]);

        return redirect('/dashboardimage')->with('success', 'Dashboard image updated successfully.');
    }

    private function readMeta(): array
    {
        return dashboardImageMeta();
    }

    private function writeMeta(array $data): void
    {
        $path = storage_path('app/' . self::META_FILE);
        File::put($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    private function optimizeUploadedImage(string $filePath, string $extension): void
    {
        if (!is_file($filePath) || !function_exists('imagecreatetruecolor')) {
            return;
        }

        $image = null;
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                $image = @imagecreatefromjpeg($filePath);
                break;
            case 'png':
                $image = @imagecreatefrompng($filePath);
                break;
            case 'webp':
                if (function_exists('imagecreatefromwebp')) {
                    $image = @imagecreatefromwebp($filePath);
                }
                break;
        }

        if (!$image) {
            return;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        if ($width <= self::MAX_IMAGE_WIDTH) {
            imagedestroy($image);

            return;
        }

        $newWidth = self::MAX_IMAGE_WIDTH;
        $newHeight = (int) round($height * ($newWidth / $width));
        $resized = imagecreatetruecolor($newWidth, $newHeight);

        if ($extension === 'png' || $extension === 'webp') {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
        }

        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);

        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($resized, $filePath, 85);
                break;
            case 'png':
                imagepng($resized, $filePath, 6);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    imagewebp($resized, $filePath, 85);
                }
                break;
        }

        imagedestroy($resized);
    }

    private function detectImageEdgeColor(string $filePath): string
    {
        if (!is_file($filePath)) {
            return '#e3eef2';
        }

        if (class_exists(\Imagick::class)) {
            try {
                $image = new \Imagick($filePath);
                $image->resizeImage(24, 24, \Imagick::FILTER_BOX, 1);
                $pixel = $image->getImagePixelColor(4, 4);
                $color = $pixel->getColor();
                $image->destroy();

                return sprintf('#%02x%02x%02x', $color['r'], $color['g'], $color['b']);
            } catch (\Throwable $e) {
                return '#e3eef2';
            }
        }

        return '#e3eef2';
    }
}
