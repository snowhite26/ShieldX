<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Module;
use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    public function store(Request $request, Module $module)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:255',
            'type'     => 'required|in:video,pdf,fiche',
            'file'     => 'required|file|max:102400', // 100 MB
            'duration' => 'nullable|integer|min:1',
        ]);

        $path = $request->file('file')->store(
            "resources/modules/{$module->id}",
            'public'
        );

        $resource = $module->resources()->create([
            'title'     => $data['title'],
            'type'      => $data['type'],
            'file_path' => $path,
            'duration'  => $data['duration'] ?? null,
            'order'     => $module->resources()->max('order') + 1,
        ]);

        ActivityLog::log('resource_uploaded', "Ressource ajoutée : {$resource->title} → {$module->title}", [
            'resource_id' => $resource->id,
            'module_id'   => $module->id,
        ]);

        return back()->with('success', "Ressource \"{$resource->title}\" ajoutée.");
    }

    public function destroy(Module $module, Resource $resource)
    {
        Storage::disk('public')->delete($resource->file_path);
        $title = $resource->title;
        $resource->delete();

        ActivityLog::log('resource_deleted', "Ressource supprimée : {$title} de {$module->title}");

        return back()->with('success', "Ressource supprimée.");
    }

    public function reorder(Request $request, Module $module)
    {
        $request->validate(['order' => 'required|array', 'order.*' => 'integer|exists:resources,id']);

        foreach ($request->order as $index => $resourceId) {
            Resource::where('id', $resourceId)->where('module_id', $module->id)->update(['order' => $index]);
        }

        return response()->json(['ok' => true]);
    }
}
