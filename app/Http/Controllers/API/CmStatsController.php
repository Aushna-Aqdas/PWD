<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Jobs\ProcessCmStats;

class CmStatsController extends Controller
{
    /**
     * Start background stats job and return tracking key.
     */
    public function queueCmStats(Request $request)
    {
        // Generate a unique key per request (unauthenticated)
        $key = Str::uuid()->toString();

        // Queue the job
        ProcessCmStats::dispatch($key);

        // Return the key to frontend for polling
        return response()->json([
            'status' => 'queued',
            'key' => $key,
            'message' => 'Stats processing started. Use this key to poll result.'
        ]);
    }

    /**
     * Return result (if ready) using key from cache.
     */
    public function getCmStatsResult(Request $request)
    {
        $key = $request->get('key');

        if (!$key) {
            return response()->json([
                'status' => 'error',
                'message' => 'Missing key.'
            ], 400);
        }

        // Try to get cached data
        $data = Cache::get("cm_stats_result_{$key}");

        if ($data) {
            return response()->json([
                'data' => $data
            ]);
        }

        return response()->json([
            'status' => 'processing',
            'message' => 'Still processing...'
        ]);
    }
}
