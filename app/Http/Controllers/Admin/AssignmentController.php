<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Models\Notification as AppNotification;

class AssignmentController extends Controller
{
    public function store(Request $request, Module $module)
    {
        $data = $request->validate([
            'assign_type' => 'required|in:users,team',
            'user_ids'    => 'required_if:assign_type,users|array',
            'user_ids.*'  => 'integer|exists:users,id',
            'team_id'     => 'required_if:assign_type,team|nullable|integer|exists:teams,id',
            'due_date'    => 'nullable|date|after:today',
        ]);

        if ($data['assign_type'] === 'team') {
            $userIds = User::where('team_id', $data['team_id'])
                ->where('role', 'employee')
                ->where('is_active', true)
                ->pluck('id')
                ->toArray();
        } else {
            $userIds = $data['user_ids'];
        }

        $dueDate = $data['due_date'] ?? null;
        $now     = now();
        $added   = 0;

        foreach ($userIds as $userId) {
            $exists = DB::table('module_user')
                ->where('user_id', $userId)
                ->where('module_id', $module->id)
                ->exists();

            if (!$exists) {
                DB::table('module_user')->insert([
                    'user_id'     => $userId,
                    'module_id'   => $module->id,
                    'assigned_at' => $now,
                    'due_date'    => $dueDate,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);

                // Notify the employee
                AppNotification::create([
                    'user_id' => $userId,
                    'title'   => 'Nouveau module assigné',
                    'message' => "Le module \"{$module->title}\" vous a été assigné" . ($dueDate ? " (échéance : {$dueDate})" : '') . '.',
                    'type'    => 'info',
                    'link'    => '/employee/modules',
                ]);

                $added++;
            }
        }

        ActivityLog::log('module_assigned', "Module \"{$module->title}\" assigné à {$added} utilisateur(s)", [
            'module_id' => $module->id,
            'user_ids'  => $userIds,
        ]);

        return back()->with('success', "{$added} assignation(s) effectuée(s).");
    }

    public function destroy(Module $module, User $user)
    {
        DB::table('module_user')
            ->where('user_id', $user->id)
            ->where('module_id', $module->id)
            ->delete();

        ActivityLog::log('module_unassigned', "Module \"{$module->title}\" retiré de {$user->name}", [
            'module_id' => $module->id,
            'user_id'   => $user->id,
        ]);

        return back()->with('success', "Assignation retirée.");
    }
}
