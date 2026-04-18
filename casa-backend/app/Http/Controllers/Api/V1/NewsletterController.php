<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        NewsletterSubscriber::updateOrCreate(
            ['email' => $request->email],
            ['is_active' => true, 'subscribed_at' => now()]
        );

        return response()->json(['message' => 'Inscription réussie à la newsletter.']);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        NewsletterSubscriber::where('email', $request->email)->update(['is_active' => false]);

        return response()->json(['message' => 'Désinscription effectuée.']);
    }
}
