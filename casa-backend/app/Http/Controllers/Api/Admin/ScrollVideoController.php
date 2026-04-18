<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScrollVideo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScrollVideoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $videos = ScrollVideo::with('taggedProducts')
            ->orderBy('position')
            ->paginate($request->per_page ?? 20);
        return response()->json($videos);
    }

    public function show(ScrollVideo $scrollVideo): JsonResponse
    {
        $scrollVideo->load(['taggedProducts.product']);
        return response()->json($scrollVideo);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cloudflare_video_id' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'position' => 'integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        $video = ScrollVideo::create($data);

        return response()->json($video, 201);
    }

    public function update(Request $request, ScrollVideo $scrollVideo): JsonResponse
    {
        $data = $request->validate([
            'cloudflare_video_id' => 'sometimes|string',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'position' => 'integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        $scrollVideo->update($data);

        return response()->json($scrollVideo);
    }

    public function destroy(ScrollVideo $scrollVideo): JsonResponse
    {
        $scrollVideo->delete();
        return response()->json(null, 204);
    }

    public function syncProducts(Request $request, ScrollVideo $scrollVideo): JsonResponse
    {
        $request->validate([
            'products' => 'array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.x_position' => 'required|numeric|min:0|max:100',
            'products.*.y_position' => 'required|numeric|min:0|max:100',
        ]);

        $scrollVideo->taggedProducts()->delete();

        foreach ($request->products as $p) {
            $scrollVideo->taggedProducts()->create($p);
        }

        return response()->json($scrollVideo->load('taggedProducts.product'));
    }
}
