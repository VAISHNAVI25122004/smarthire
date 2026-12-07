<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $status = $request->query('status');

        $companies = Company::query()
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true),
                fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.companies.index', [
            'companies' => $companies,
            'currentStatus' => $status,
        ]);
    }

    public function updateStatus(Request $request, Company $company)
   {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'rejection_reason' => ['required_if:status,rejected', 'nullable', 'string', 'max:1000'],
      ]);

        $company->update([
            'status' => $data['status'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'verified_until' => $data['status'] === 'approved' ? now()->addYear() : $company->verified_until,
            'rejection_reason' => $data['status'] === 'rejected' ? $data['rejection_reason'] : null,
        ]);

        return back()->with('success', "{$company->name} is now {$data['status']}.");
    }
}
