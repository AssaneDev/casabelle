<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ScrollVideoResource;
use App\Models\ScrollVideo;
use App\Models\ScrollVideoLike;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScrollVideoController extends Controller
{
    public function feed(Request $request): JsonResponse
    {
        $limit = min($request->integer('limit', 10), 20);
        $cursor = $request->get('cursor');

        $query = ScrollVideo::with(['products.primaryImage'])->active()->orderByDesc('published_at')->orderByDesc('id');

        if ($cursor) {
            $query->where('id', '<', $cursor);
        }

        $videos = $query->limit($limit + 1)->get();
        $hasMore = $videos->count() > $limit;
        if ($hasMore) $videos = $videos->take($limit);

        $nextCursor = $hasMore ? $videos->last()->id : null;

        return response()->json([
            'data' => ScrollVideoResource::collection($videos),
            'next_cursor' => $nextCursor,
            'has_more' => $hasMore,
        ]);
    }

    public function like(Request $request, int $id): JsonResponse
    {
        $video = ScrollVideo::findOrFail($id);
        $userId = $request->user()?->id;
        $sessionId = $request->input('session_id');

        $exists = ScrollVideoLike::where('scroll_video_id', $id)
            ->when($userId, fn ($q) => $q->where('customer_id', $userId))
            ->when(!$userId && $sessionId, fn ($q) => $q->where('session_id', $sessionId))
            ->exists();

        if ($exists) {
            ScrollVideoLike::where('scroll_video_id', $id)
                ->when($userId, fn ($q) => $q->where('customer_id', $userId))
                ->when(!$userId && $sessionId, fn ($q) => $q->where('session_id', $sessionId))
                ->delete();
            $video->decrement('likes_count');
            $liked = false;
        } else {
            ScrollVideoLike::create([
                'scroll_video_id' => $id,
                'customer_id' => $userId,
                'session_id' => $sessionId,
            ]);
            $video->increment('likes_count');
            $liked = true;
        }

        return response()->json(['liked' => $liked, 'likes_count' => $video->fresh()->likes_count]);
    }
}
