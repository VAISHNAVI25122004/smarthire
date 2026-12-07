<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $status = $request->query('status');

        $tickets = SupportTicket::with('user')
            ->when(
                in_array($status, ['open', 'closed'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.support-tickets.index', [
            'tickets' => $tickets,
            'currentStatus' => $status,
        ]);
    }

    public function reply(Request $request, SupportTicket $supportTicket): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'admin_reply' => ['required', 'string', 'max:2000'],
        ]);

        $supportTicket->update([
            'admin_reply' => $data['admin_reply'],
            'replied_by' => $request->user()->id,
            'replied_at' => now(),
            'status' => $request->boolean('close') ? 'closed' : 'open',
        ]);

        return back()->with('success', 'Reply saved.');
    }
}