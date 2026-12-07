<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataRequestController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $status = $request->query('status');

        $requests = DataRequest::with('user')
            ->when(
                in_array($status, ['pending', 'completed', 'rejected'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.data-requests.index', [
            'requests' => $requests,
            'currentStatus' => $status,
        ]);
    }

    public function update(Request $request, DataRequest $dataRequest): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:completed,rejected'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $dataRequest->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? null,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        return back()->with('success', 'Request marked as '.$data['status'].'.');
    }
}