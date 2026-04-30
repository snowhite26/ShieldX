<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Module;
use App\Models\PhishingCampaign;
use App\Models\PhishingEmail;
use App\Models\PhishingResult;
use App\Models\Team;
use App\Models\User;
use App\Jobs\SendPhishingEmailJob;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PhishingCampaignController extends Controller
{
    public function index()
    {
        $campaigns = PhishingCampaign::withCount([
                'results',
                'results as opened_count'   => fn ($q) => $q->whereNotNull('opened_at'),
                'results as clicked_count'  => fn ($q) => $q->whereNotNull('clicked_at'),
                'results as reported_count' => fn ($q) => $q->whereNotNull('reported_at'),
            ])
            ->with('creator:id,name')
            ->latest()
            ->get();

        return view('pages.admin.phishing.index', compact('campaigns'));
    }

    public function create()
    {
        $modules = Module::where('is_active', true)->orderBy('title')->get(['id', 'title']);
        $teams   = Team::orderBy('name')->get(['id', 'name']);
        $users   = User::where('role', 'employee')->where('is_active', true)->orderBy('name')->get(['id', 'name', 'email', 'team_id']);

        return view('pages.admin.phishing.create', compact('modules', 'teams', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'              => 'required|string|max:255',
            'description'        => 'nullable|string',
            'redirect_module_id' => 'nullable|integer|exists:modules,id',
            'scheduled_at'       => 'nullable|date|after:now',
            // Email template
            'email_subject'      => 'required|string|max:255',
            'email_body'         => 'required|string',
            'sender_name'        => 'required|string|max:100',
            'sender_email'       => 'required|email',
            // Targets
            'target_type'        => 'required|in:all,team,users',
            'target_team_id'     => 'required_if:target_type,team|nullable|integer|exists:teams,id',
            'target_user_ids'    => 'required_if:target_type,users|nullable|array',
            'target_user_ids.*'  => 'integer|exists:users,id',
        ]);

        $campaign = PhishingCampaign::create([
            'title'              => $data['title'],
            'description'        => $data['description'] ?? null,
            'created_by'         => auth()->id(),
            'status'             => $data['scheduled_at'] ? 'scheduled' : 'draft',
            'redirect_module_id' => $data['redirect_module_id'] ?? null,
            'scheduled_at'       => $data['scheduled_at'] ?? null,
        ]);

        PhishingEmail::create([
            'campaign_id'  => $campaign->id,
            'subject'      => $data['email_subject'],
            'body'         => $data['email_body'],
            'sender_name'  => $data['sender_name'],
            'sender_email' => $data['sender_email'],
        ]);

        // Build target list
        $userIds = match ($data['target_type']) {
            'all'   => User::where('role', 'employee')->where('is_active', true)->pluck('id')->toArray(),
            'team'  => User::where('team_id', $data['target_team_id'])->where('role', 'employee')->where('is_active', true)->pluck('id')->toArray(),
            'users' => $data['target_user_ids'] ?? [],
        };

        $email = $campaign->emails()->first();
        foreach ($userIds as $userId) {
            PhishingResult::create([
                'campaign_id'       => $campaign->id,
                'user_id'           => $userId,
                'phishing_email_id' => $email->id,
                'tracking_token'    => Str::uuid()->toString(),
            ]);
        }

        ActivityLog::log('phishing_campaign_created', "Campagne phishing créée : {$campaign->title}", ['campaign_id' => $campaign->id]);

        return redirect()->route('admin.phishing.index')
            ->with('success', "Campagne créée avec {$email->results()->count()} destinataire(s).");
    }

    public function launch(PhishingCampaign $campaign)
    {
        if (!in_array($campaign->status, ['draft', 'scheduled'])) {
            return back()->with('error', 'Cette campagne ne peut pas être lancée.');
        }

        $campaign->update(['status' => 'active', 'started_at' => now()]);

        // Dispatch a job per target
        foreach ($campaign->results as $result) {
            SendPhishingEmailJob::dispatch($result);
        }

        ActivityLog::log('phishing_campaign_launched', "Campagne phishing lancée : {$campaign->title}", ['campaign_id' => $campaign->id]);

        return back()->with('success', "Campagne lancée — {$campaign->results()->count()} emails en file d'attente.");
    }

    public function complete(PhishingCampaign $campaign)
    {
        $campaign->update(['status' => 'completed', 'ended_at' => now()]);
        return back()->with('success', 'Campagne terminée.');
    }

    public function destroy(PhishingCampaign $campaign)
    {
        $title = $campaign->title;
        $campaign->delete();
        ActivityLog::log('phishing_campaign_deleted', "Campagne phishing supprimée : {$title}");
        return redirect()->route('admin.phishing.index')->with('success', 'Campagne supprimée.');
    }
}
