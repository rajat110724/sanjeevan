<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveDrawingRequest;
use App\Http\Requests\UpdateDrawingRequest;
use App\Services\DrawingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DrawingController extends Controller
{
    protected DrawingService $service;

    public function __construct(DrawingService $service)
    {
        $this->service = $service;
    }

    /**
     * List drawings for a module + reference.
     * GET /drawing?module_name=&reference_id=
     */
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'module_name' => 'required|string|max:100',
            'reference_id' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $items = $this->service->list(
            $request->module_name,
            (int) $request->reference_id
        )->map(function ($item) {
            return $this->formatDrawing($item);
        });

        return response()->json([
            'status' => 1,
            'message' => 'OK',
            'items' => $items,
        ]);
    }

    /**
     * Save a new drawing.
     * POST /drawing/save
     */
    public function store(SaveDrawingRequest $request)
    {
        try {
            $drawing = $this->service->save($request->validated());

            return response()->json([
                'status' => 1,
                'message' => 'Drawing saved successfully.',
                'item' => $this->formatDrawing($drawing),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 0,
                'message' => 'Failed to save drawing: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a single drawing (includes canvas_json for re-edit).
     * GET /drawing/{id}
     */
    public function show($id)
    {
        $drawing = $this->service->find((int) $id);
        if (!$drawing) {
            return response()->json(['status' => 0, 'message' => 'Drawing not found.'], 404);
        }

        return response()->json([
            'status' => 1,
            'message' => 'OK',
            'item' => $this->formatDrawing($drawing, true),
        ]);
    }

    /**
     * Update an existing drawing.
     * PUT /drawing/update/{id}
     */
    public function update(UpdateDrawingRequest $request, $id)
    {
        $drawing = $this->service->find((int) $id);
        if (!$drawing) {
            return response()->json(['status' => 0, 'message' => 'Drawing not found.'], 404);
        }

        try {
            $updated = $this->service->update($drawing, $request->validated());

            return response()->json([
                'status' => 1,
                'message' => 'Drawing updated successfully.',
                'item' => $this->formatDrawing($updated),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 0,
                'message' => 'Failed to update drawing: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a drawing.
     * DELETE /drawing/delete/{id}
     */
    public function destroy($id)
    {
        $drawing = $this->service->find((int) $id);
        if (!$drawing) {
            return response()->json(['status' => 0, 'message' => 'Drawing not found.'], 404);
        }

        $this->service->delete($drawing);

        return response()->json([
            'status' => 1,
            'message' => 'Drawing deleted successfully.',
        ]);
    }

    /**
     * Stream a drawing file (works without public/storage symlink).
     * GET /drawing/file/{id}
     */
    public function file($id)
    {
        $drawing = $this->service->find((int) $id);
        if (!$drawing) {
            abort(404, 'Drawing not found.');
        }

        $absolute = $this->service->resolveAbsolutePath($drawing->image_path);
        if (!$absolute) {
            abort(404, 'Drawing file not found.');
        }

        return response()->file($absolute);
    }

    /**
     * Upload a background image to draw over.
     * POST /drawing/upload
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|file|mimes:jpg,jpeg,png,webp|max:10240',
            'reference_id' => 'nullable|integer|min:1',
        ], [
            'image.max' => 'Max upload size is 10MB.',
            'image.mimes' => 'Allowed formats: PNG, JPEG, WEBP.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $mrdNo = $request->filled('reference_id') ? (int) $request->reference_id : null;
            $path = $this->service->storeUpload($request->file('image'), $mrdNo);

            return response()->json([
                'status' => 1,
                'message' => 'Image uploaded successfully.',
                'path' => $path,
                'url' => $this->service->publicUrl($path),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 0,
                'message' => 'Upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    protected function formatDrawing($drawing, bool $includeJson = false): array
    {
        $data = [
            'id' => $drawing->id,
            'module_name' => $drawing->module_name,
            'reference_id' => $drawing->reference_id,
            'title' => $drawing->title,
            'image_path' => $drawing->image_path,
            'image_url' => $drawing->image_url,
            'image_width' => $drawing->image_width,
            'image_height' => $drawing->image_height,
            'created_by' => $drawing->created_by,
            'updated_by' => $drawing->updated_by,
            'created_at' => optional($drawing->created_at)->format('Y-m-d H:i:s'),
            'updated_at' => optional($drawing->updated_at)->format('Y-m-d H:i:s'),
        ];

        if ($includeJson) {
            $data['canvas_json'] = $drawing->canvas_json;
        }

        return $data;
    }
}
