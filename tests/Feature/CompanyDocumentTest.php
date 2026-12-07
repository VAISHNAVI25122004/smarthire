<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureTwoFactor;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyDocumentTest extends TestCase
{
    use RefreshDatabase;

    private const PDF = "%PDF-1.4\n1 0 obj\n<< >>\nendobj\n%%EOF";

    private function recruiterWithCompany(string $status = 'approved'): array
    {
        $company = Company::create([
            'name' => 'Acme',
            'status' => $status,
            'verified_until' => now()->addYear(),
        ]);

        $recruiter = User::factory()->create([
            'role' => 'recruiter',
            'company_id' => $company->id,
            'email_verified_at' => now(),
        ]);

        return [$recruiter, $company];
    }

    public function test_recruiter_can_upload_a_valid_pdf(): void
    {
        Storage::fake('local');
        $this->withoutMiddleware(EnsureTwoFactor::class);
        [$recruiter, $company] = $this->recruiterWithCompany();

        $this->actingAs($recruiter)
            ->post(route('recruiter.company.document'), [
                'document' => UploadedFile::fake()->createWithContent('registration.pdf', self::PDF),
            ])
            ->assertSessionHasNoErrors();

        $company->refresh();
        $this->assertNotNull($company->verification_document_path);
        $this->assertNotNull($company->verification_submitted_at);
        Storage::disk('local')->assertExists($company->verification_document_path);
    }

    public function test_fake_pdf_is_rejected(): void
    {
        Storage::fake('local');
        $this->withoutMiddleware(EnsureTwoFactor::class);
        [$recruiter, $company] = $this->recruiterWithCompany();

        $this->actingAs($recruiter)
            ->post(route('recruiter.company.document'), [
                'document' => UploadedFile::fake()->createWithContent('fake.pdf', 'plain text, not a pdf'),
            ])
            ->assertSessionHasErrors('document');

        $company->refresh();
        $this->assertNull($company->verification_document_path);
    }

    public function test_uploading_after_rejection_sends_company_back_to_pending(): void
    {
        Storage::fake('local');
        $this->withoutMiddleware(EnsureTwoFactor::class);
        [$recruiter, $company] = $this->recruiterWithCompany('rejected');
        $company->update(['rejection_reason' => 'Unclear scan']);

        $this->actingAs($recruiter)->post(route('recruiter.company.document'), [
            'document' => UploadedFile::fake()->createWithContent('registration.pdf', self::PDF),
        ]);

        $company->refresh();
        $this->assertSame('pending', $company->status);
        $this->assertNull($company->rejection_reason);
    }

    public function test_admin_can_download_the_document(): void
    {
        Storage::fake('local');
        $this->withoutMiddleware(EnsureTwoFactor::class);

        Storage::disk('local')->put('company-documents/registration.pdf', self::PDF);
        $company = Company::create([
            'name' => 'Acme',
            'status' => 'pending',
            'verification_document_path' => 'company-documents/registration.pdf',
        ]);

        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.companies.document', $company))
            ->assertOk()
            ->assertHeader('content-disposition');
    }

    public function test_recruiter_cannot_download_documents_from_the_admin_area(): void
    {
        Storage::fake('local');
        $this->withoutMiddleware(EnsureTwoFactor::class);
        [$recruiter, $company] = $this->recruiterWithCompany();

        Storage::disk('local')->put('company-documents/registration.pdf', self::PDF);
        $company->update(['verification_document_path' => 'company-documents/registration.pdf']);

        $this->actingAs($recruiter)
            ->get(route('admin.companies.document', $company))
            ->assertForbidden();
    }
}