<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\CmsPage;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function banners(Request $request): JsonResponse
    {
        $placement = $request->get('placement');
        $query = Banner::active();
        if ($placement) $query->where('placement', $placement);
        $banners = $query->orderBy('position')->get();

        return response()->json($banners->map(fn ($b) => [
            'id' => $b->id,
            'title' => $b->title,
            'subtitle' => $b->subtitle,
            'image_url' => $b->image_url,
            'link_url' => $b->link_url ?? $b->cta_url,
            'placement' => $b->placement ?? $b->position,
        ]));
    }

    public function page(string $slug): JsonResponse
    {
        $page = CmsPage::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return response()->json([
            'id' => $page->id,
            'title' => $page->title,
            'slug' => $page->slug,
            'content' => $page->content,
            'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description,
        ]);
    }

    public function faqs(Request $request): JsonResponse
    {
        $category = $request->get('category');
        $query = Faq::where('is_active', true);
        if ($category) $query->where('category', $category);
        $faqs = $query->orderBy('position')->get();

        return response()->json($faqs->map(fn ($f) => [
            'id' => $f->id,
            'question' => $f->question,
            'answer' => $f->answer,
            'category' => $f->category,
        ]));
    }
}
