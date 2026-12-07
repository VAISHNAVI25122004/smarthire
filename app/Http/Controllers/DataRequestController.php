<?php

namespace App\Http\Controllers;

use App\Models\DataRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DataRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:export,deletion'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $userId = $request->user()->id;

        // One open request at a time, so the admin queue stays clear.
        $hasPending = DataRequest::where('user_id', $userId)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return back()->withErrors(['type' => 'You already have a pending request.']);
        }

        DataRequest::create([
            'user_id' => $userId,
            'type' => $data['type'],
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your request has been received. An administrator will review it.');
    }
}