<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\CmsPage;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContentController extends Controller
{
    // Banners
    public function banners(): JsonResponse
    {
        return response()->json(Banner::orderBy('created_at', 'desc')->get());
    }

    public function storeBanner(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'image_url' => 'nullable|string',
            'link_url' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'placement' => 'required|in:hero,secondary,popup',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
        ]);

        return response()->json(Banner::create($data), 201);
    }

    public function updateBanner(Request $request, Banner $banner): JsonResponse
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'subtitle' => 'nullable|string',
            'image_url' => 'nullable|string',
            'link_url' => 'nullable|string',
            'cta_text' => 'nullable|string',
            'placement' => 'sometimes|in:hero,secondary,popup',
            'is_active' => 'boolean',
            'starts_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
        ]);

        $banner->update($data);
        return response()->json($banner);
    }

    public function destroyBanner(Banner $banner): JsonResponse
    {
        $banner->delete();
        return response()->json(null, 204);
    }

    // CMS Pages
    public function pages(): JsonResponse
    {
        return response()->json(CmsPage::orderBy('title')->get());
    }

    public function storePage(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:cms_pages,slug',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        return response()->json(CmsPage::create($data), 201);
    }

    public function updatePage(Request $request, CmsPage $cmsPage): JsonResponse
    {
        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'slug' => "sometimes|string|unique:cms_pages,slug,{$cmsPage->id}",
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $cmsPage->update($data);
        return response()->json($cmsPage);
    }

    public function destroyPage(CmsPage $cmsPage): JsonResponse
    {
        $cmsPage->delete();
        return response()->json(null, 204);
    }

    // FAQs
    public function faqs(): JsonResponse
    {
        return response()->json(Faq::orderBy('position')->get());
    }

    public function storeFaq(Request $request): JsonResponse
    {
        $data = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'category' => 'nullable|string',
            'position' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        return response()->json(Faq::create($data), 201);
    }

    public function updateFaq(Request $request, Faq $faq): JsonResponse
    {
        $data = $request->validate([
            'question' => 'sometimes|string',
            'answer' => 'sometimes|string',
            'category' => 'nullable|string',
            'position' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);
        $faq->update($data);
        return response()->json($faq);
    }

    public function destroyFaq(Faq $faq): JsonResponse
    {
        $faq->delete();
        return response()->json(null, 204);
    }

    public function uploadBannerImage(Request $request): JsonResponse
    {
        $request->validate(['image' => 'required|image|max:5120']);
        $path = $request->file('image')->store('banners', 's3');
        $url = rtrim(config('filesystems.disks.s3.url', ''), '/') . '/' . $path;
        return response()->json(['url' => $url]);
    }
}
