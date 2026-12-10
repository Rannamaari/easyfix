<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookingSetting;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    /**
     * The services shown on the app's home screen, in the same order as the website.
     */
    public function index(): JsonResponse
    {
        $categories = ServiceCategory::query()
            ->with(['services' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
            ->active()
            ->ordered()
            ->get();

        return response()->json([
            // Shown next to the "urgent" switch, the same amount the website shows.
            'booking' => [
                'urgent_surcharge' => (float) BookingSetting::current()->urgent_surcharge_amount,
            ],
            'data' => $categories->map(fn (ServiceCategory $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                // Which picture to draw for it, e.g. "ac-repair" or "plumbing".
                'icon' => $category->illustrationName(),
                'description' => $category->description,
                'services' => $category->services->map(fn (Service $service) => [
                    'id' => $service->id,
                    'name' => $service->name,
                    'description' => $service->description,
                ])->values(),
            ])->values(),
        ]);
    }
}
