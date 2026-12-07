<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_company_with_future_verification_is_approved(): void
    {
        $company = Company::create([
            'name' => 'Acme',
            'status' => 'approved',
            'verified_until' => now()->addMonth(),
        ]);

        $this->assertTrue($company->isApproved());
        $this->assertFalse($company->verificationExpired());
    }

    public function test_expired_verification_is_not_approved(): void
    {
        $company = Company::create([
            'name' => 'Acme',
            'status' => 'approved',
            'verified_until' => now()->subDay(),
        ]);

        $this->assertFalse($company->isApproved());
        $this->assertTrue($company->verificationExpired());
    }

    public function test_approved_company_without_an_expiry_date_stays_approved(): void
    {
        // Companies approved before this feature have no expiry date yet.
        $company = Company::create(['name' => 'Acme', 'status' => 'approved']);

        $this->assertTrue($company->isApproved());
        $this->assertFalse($company->verificationExpired());
    }

    public function test_pending_company_is_not_approved(): void
    {
        $company = Company::create(['name' => 'Acme', 'status' => 'pending']);

        $this->assertFalse($company->isApproved());
    }
}