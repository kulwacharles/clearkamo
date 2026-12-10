<?php

namespace Tests\Feature;

use App\Livewire\Frontend\InquiryForm;
use App\Models\BusinessInquiry;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class InquiryFormTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('inquiry-form:127.0.0.1');
    }

    private function filled(string $mode = 'inquiry')
    {
        return Livewire::test(InquiryForm::class, ['mode' => $mode])
            ->set('full_name', 'Test Person')
            ->set('email', 'person@example.org')
            ->set('company_name', 'Example Organisation');
    }

    public function test_an_inquiry_is_saved(): void
    {
        $this->filled()->set('details', 'Scope text')->call('submit')->assertHasNoErrors()->assertSet('submitted', true);

        $saved = BusinessInquiry::where('email', 'person@example.org')->sole();
        $this->assertSame('new', $saved->status);
        $this->assertStringContainsString('Scope text', $saved->business_summary);
    }

    public function test_a_call_request_records_timeframe_and_project(): void
    {
        $this->filled('call')->set('topic', 'Nyumba ni Choo')->call('submit')->assertHasNoErrors();

        $summary = BusinessInquiry::where('email', 'person@example.org')->sole()->business_summary;
        $this->assertStringContainsString('Preferred timeframe: Next Week', $summary);
        $this->assertStringContainsString('Project of interest: Nyumba ni Choo', $summary);
    }

    public function test_required_fields_and_options_are_validated(): void
    {
        // The focus field is hidden by default (client request) and so not required.
        Livewire::test(InquiryForm::class)->assertDontSee('Program Focus Area')->call('submit')
            ->assertHasErrors(['full_name', 'email', 'company_name'])->assertHasNoErrors('focus');

        // When the admin lists focus areas again, the field is shown and checked.
        \App\Models\SiteContent::put(['inquiry_focus' => "WASH\nPublic Health"]);
        Livewire::test(InquiryForm::class)->assertSee('Program Focus Area')->set('focus', 'Not an option')->call('submit')
            ->assertHasErrors(['full_name', 'email', 'company_name', 'focus']);
    }

    public function test_honeypot_submissions_are_not_saved(): void
    {
        $this->filled()->set('website', 'spam')->call('submit');

        $this->assertSame(0, BusinessInquiry::where('email', 'person@example.org')->count());
    }

    public function test_repeated_submissions_are_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->filled()->call('submit')->assertHasNoErrors();
        }

        $this->filled()->call('submit')->assertHasErrors('form');
    }
}
