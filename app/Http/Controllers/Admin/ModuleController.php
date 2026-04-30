<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Module;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::withCount(['resources', 'users'])
            ->with('creator:id,name')
            ->orderBy('order')
            ->get();

        return view('pages.admin.modules.index', compact('modules'));
    }

    public function create()
    {
        return view('pages.admin.modules.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:obligatoire,optionnel',
            'deadline'    => 'nullable|date',
            'is_active'   => 'boolean',
            'order'       => 'nullable|integer|min:0',
        ]);

        $data['created_by'] = auth()->id();
        $data['is_active']  = $request->boolean('is_active', true);
        $data['order']      = $data['order'] ?? (Module::max('order') + 1);

        // Convert null to empty string for database constraint
        $data['description'] = $data['description'] ?? '';
        if (empty($data['deadline'])) {
            unset($data['deadline']);
        }

        $module = Module::create($data);

        ActivityLog::log('module_created', "Module créé : {$module->title}", ['module_id' => $module->id]);

        return redirect()->route('admin.modules.edit', $module)
            ->with('success', 'Module créé. Ajoutez maintenant des ressources et un quiz.');
    }

    public function edit(Module $module)
    {
        $module->load(['resources', 'quiz.questions.answers', 'users:id,name,email,team_id']);

        $teams     = Team::with('members:id,name,email,team_id')->get();
        $allUsers  = User::where('role', 'employee')->where('is_active', true)->with('team:id,name')->get();
        $assignedIds = $module->users->pluck('id')->toArray();

        return view('pages.admin.modules.edit', compact('module', 'teams', 'allUsers', 'assignedIds'));
    }

    public function update(Request $request, Module $module)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:obligatoire,optionnel',
            'deadline'    => 'nullable|date',
            'is_active'   => 'boolean',
            'order'       => 'nullable|integer|min:0',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        // Convert null to empty string for database constraint
        $data['description'] = $data['description'] ?? '';
        if (empty($data['deadline'])) {
            unset($data['deadline']);
        }

        $module->update($data);

        ActivityLog::log('module_updated', "Module mis à jour : {$module->title}", ['module_id' => $module->id]);

        return back()->with('success', 'Module mis à jour.');
    }

    public function destroy(Module $module)
    {
        $title = $module->title;
        $module->delete();

        ActivityLog::log('module_deleted', "Module supprimé : {$title}");

        return redirect()->route('admin.modules.index')->with('success', 'Module supprimé.');
    }
}
