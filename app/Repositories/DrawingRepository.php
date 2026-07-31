<?php

namespace App\Repositories;

use App\Models\DrawingImage;
use Illuminate\Database\Eloquent\Collection;

class DrawingRepository
{
    public function find(int $id): ?DrawingImage
    {
        return DrawingImage::find($id);
    }

    public function findByModule(string $moduleName, int $referenceId): Collection
    {
        return DrawingImage::where('module_name', $moduleName)
            ->where('reference_id', $referenceId)
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $data): DrawingImage
    {
        return DrawingImage::create($data);
    }

    public function update(DrawingImage $drawing, array $data): DrawingImage
    {
        $drawing->fill($data);
        $drawing->save();

        return $drawing;
    }

    public function delete(DrawingImage $drawing): bool
    {
        return (bool) $drawing->delete();
    }
}
