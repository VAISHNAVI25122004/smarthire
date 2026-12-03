<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Company\UpdateCompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
