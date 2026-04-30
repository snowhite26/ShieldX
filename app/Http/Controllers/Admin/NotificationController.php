<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $teams = Team::orderBy('name')->get();
        $users = User::where('role', '!=', 'admin')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);

        $recent = Notification::with('user:id,name,email,role')
            ->latest()
            ->take(20)
            ->get();

        return view('pages.admin.notifications.index', [
            'title'             => 'Notifications',
            'teams'             => $teams,
            'users'             => $users,
            'recentNotifications' => $recent,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
            'type'    => ['required', 'in:reminder,quiz_failed,alert,info,deadline'],
            'target'  => ['required', 'in:all,all_employees,all_managers,team,user'],
            'team_id' => ['nullable', 'required_if:target,team', 'exists:teams,id'],
            'user_id' => ['nullable', 'required_if:target,user', 'exists:users,id'],
            'link'    => ['nullable', 'string', 'max:500'],
        ]);

        $userIds = match ($validated['target']) {
            'all_employees' => User::where('role', 'employee')->where('is_active', true)->pluck('id'),
            'all_managers'  => User::where('role', 'manager')->where('is_active', true)->pluck('id'),
            'all'           => User::where('role', '!=', 'admin')->where('is_active', true)->pluck('id'),
            'team'          => User::where('team_id', $validated['team_id'])->where('is_active', true)->pluck('id'),
            'user'          => collect([$validated['user_id']]),
        };

        if ($userIds->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['target' => 'Aucun destinataire trouvé pour cette cible.']);
        }

        $now = now();
        $rows = $userIds->map(fn ($id) => [
            'user_id'    => $id,
            'title'      => $validated['title'],
            'message'    => $validated['message'],
            'type'       => $validated['type'],
            'link'       => $validated['link'] ?? null,
            'read_at'    => null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        Notification::insert($rows);

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', count($rows) . ' notification(s) envoyée(s) avec succès.');
    }
}