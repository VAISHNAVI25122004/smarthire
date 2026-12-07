<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\Company\CompanyDocumentRequest;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function edit(Request $request): View
    {
        $company = $this->ownCompany($request);

        return view('recruiter.company.edit', ['company' => $company]);
    }

    public function update(UpdateCompanyRequest $request): RedirectResponse
    {
        $company = $this->ownCompany($request);

        $data = $request->validated();

        // A rejected company that the recruiter edits goes back into the review queue.
        if ($company->status === 'rejected') {
            $data['status'] = 'pending';
        }

        $company->update($data);

        return redirect()->route('recruiter.pending')
            ->with('success', 'Company details saved.');
    }

    public function uploadDocument(CompanyDocumentRequest $request)
    {
        $company = $this->ownCompany($request);
        $wasRejected = $company->status === 'rejected';

        $path = $request->file('document')->store('company-documents', 'local');

        // Remove the previous document so only the latest one is kept.
        if ($company->verification_document_path) {
            Storage::disk('local')->delete($company->verification_document_path);
        }

        $company->update([
            'verification_document_path' => $path,
            'verification_submitted_at' => now(),
            // A rejected company goes back into the review queue.
            'status' => $wasRejected ? 'pending' : $company->status,
            'rejection_reason' => $wasRejected ? null : $company->rejection_reason,
        ]);

        return back()->with('success', 'Verification document uploaded. An administrator will review it.');
    }

    /**
     * Returns the logged-in recruiter's own company, or aborts with 403.
     */
    private function ownCompany(Request $request): Company
    {
        $user = $request->user();

        abort_unless($user->isRecruiter(), 403);

        $company = $user->company;

        abort_if($company === null, 403, 'No company is linked to this account.');

        return $company;
    }

    
}
