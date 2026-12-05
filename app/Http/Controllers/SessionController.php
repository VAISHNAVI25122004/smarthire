<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $sessions = DB::table('sessions')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('last_activity')
            ->get()
            ->map(fn ($row) => (object) [
                'id' => $row->id,
                'ip' => $row->ip_address,
                'agent' => \Illuminate\Support\Str::limit($row->user_agent ?? 'Unknown device', 80),
                'last_activity' => \Carbon\Carbon::createFromTimestamp($row->last_activity),
                'current' => $row->id === $request->session()->getId(),
            ]);

        return view('profile.sessions', compact('sessions'));
    }

    public function logoutOthers(Request $request)
    {
        $request->validate(['password' => ['required', 'current_password']]);

        $count = DB::table('sessions')
            ->where('user_id', $request->user()->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        AuditLog::record('session.logged_out_others', $request->user(), ['sessions_ended' => $count]);

        return back()->with('success', "Signed out of {$count} other session(s).");
    }

    public function destroy(Request $request, string $id)
    {
        $deleted = DB::table('sessions')
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        AuditLog::record('session.revoked', $request->user(), ['revoked' => $deleted > 0]);

        return back()->with($deleted ? 'success' : 'error', $deleted ? 'Session signed out.' : 'That session could not be signed out.');
    }
}