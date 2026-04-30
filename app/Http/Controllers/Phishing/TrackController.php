<?php

namespace App\Http\Controllers\Phishing;

use App\Http\Controllers\Controller;
use App\Models\PhishingResult;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    // 1×1 transparent pixel served when email is opened
    public function open(string $token)
    {
        $result = PhishingResult::where('tracking_token', $token)->first();
        if ($result && !$result->opened_at) {
            $result->update(['opened_at' => now()]);
        }

        return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'), 200, [
            'Content-Type'  => 'image/gif',
            'Cache-Control' => 'no-store, no-cache',
            'Pragma'        => 'no-cache',
        ]);
    }

  // app/Http/Controllers/Phishing/TrackController.php:27-40
public function click(string $token)
{
    $result = PhishingResult::where('tracking_token', $token)->first();

    if (!$result) {
        abort(404);
    }

    $update = [];
    if (!$result->clicked_at) {
        $update['clicked_at'] = now();
    }
    if (!$result->opened_at) {
        $update['opened_at'] = now();
    }
    if ($update) {
        $result->update($update);
    }

    return redirect()->route('phishing.awareness', $token);
}

    // Awareness landing page
    public function awareness(string $token)
    {
        $result = PhishingResult::where('tracking_token', $token)
            ->with('campaign.redirectModule')
            ->first();

        if (!$result) {
            abort(404);
        }

        if (!$result->redirected_to_training) {
            $result->update(['redirected_to_training' => true]);
        }

        $module = $result->campaign?->redirectModule;

        return view('pages.phishing.awareness', compact('result', 'module'));
    }

    // Employee clicks "Report phishing" from awareness page or dashboard
    public function report(string $token)
    {
        $result = PhishingResult::where('tracking_token', $token)->first();

        if (!$result) {
            abort(404);
        }

        if (!$result->reported_at) {
            $result->update(['reported_at' => now()]);
        }

        return response()->json(['ok' => true]);
    }
}
