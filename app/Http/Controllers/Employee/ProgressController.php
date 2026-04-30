<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Services\ProgressService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    public function __construct(private ProgressService $progressService) {}

    public function markResource(Resource $resource)
    {
        $user   = auth()->user();
        $module = $resource->module;

        // Verify the user is assigned to this module
        if (!$user->modules()->where('module_id', $module->id)->exists()) {
            abort(403);
        }

        DB::table('resource_user')->upsert(
            [
                'user_id'          => $user->id,
                'resource_id'      => $resource->id,
                'viewed_at'        => now(),
                'completed'        => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            ['user_id', 'resource_id'],
            ['viewed_at', 'completed', 'updated_at']
        );

        $this->progressService->recalculate($user->id, $module->id);

        return response()->json(['ok' => true]);
    }
}
