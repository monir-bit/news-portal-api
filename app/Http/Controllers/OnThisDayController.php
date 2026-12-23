<?php

namespace App\Http\Controllers;

use App\Http\Resources\OnThisDayResource;
use App\Models\OnThisDay;
use Illuminate\Http\JsonResponse;
use Rakibmiah99\AgamirsomoySharedCache\CacheKey;
use Rakibmiah99\AgamirsomoySharedCache\CacheTags;
use Rakibmiah99\AgamirsomoySharedCache\SharedCache;

class OnThisDayController extends Controller
{
    /**
     * Latest active "On This Day" entry.
     */
    public function latest(SharedCache $sharedCache): JsonResponse
    {
        $onThisDay = $sharedCache->remember(
            CacheKey::onThisDayLatestActive(),
            [CacheTags::onThisDay()],
            fn () => OnThisDay::query()
                ->where('is_active', true)
                ->latest('created_at')
                ->first(),
        );

        return response()->json([
            'data' => $onThisDay !== null ? new OnThisDayResource($onThisDay) : null,
        ]);
    }
}
