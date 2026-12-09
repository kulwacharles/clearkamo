<?php

namespace Tests\Feature;

use App\Livewire\Admin\ScreenTexts;
use App\Livewire\Frontend\InquiryForm;
use App\Models\BusinessInquiry;
use App\Models\Contact;
use App\Models\SiteContent;
use App\Models\Testimony;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ClientFeedbackTest extends TestCase
{
    use DatabaseTransactions;

    public function test_home_page_follows_the_client_comments(): void
    {
        $page = $this->get('/')->assertOk();
        $page->assertDontSee('Trusted Delivery Partner')->assertDontSee('Institutional Foundation')->assertDontSee('Advisory Capabilities')
            ->assertDontSee('Proven Track Record')->assertDontSee('Evidence &amp; Policy Insights', false)->assertDontSee('Book an Advisory Call')
            ->assertDontSee('years of experience')->assertDontSee('development banks')->assertDontSee('Adoption Architecture')
            ->assertDontSee('aria-label="'.SiteContent::text('aria_filter').'"', false)
            ->assertSee('Clients and Partners')->assertSee('The Delivery Challenge')->assertSee('Resources with contributions by CLEARKAMO')
            ->assertSee('<span class="ckm-logo-name">Unilever</span>', false)->assertSee('<span class="ckm-logo-name">World Bank</span>', false);
        // The chat is off until an admin switches it on.
        $page->assertDontSee('embed.tawk.to')->assertDontSee('Chat with us');
    }

    public function test_publications_are_newest_first(): void
    {
        $years = collect(\App\Models\Publication::where('status', 'published')->get())->sortByDesc(fn ($p) => (int) $p->year)->pluck('title')->map(fn ($t) => trim(preg_replace('/\s*\(\d{4}\)\s*$/', '', $t)))->values();
        $this->get('/')->assertSeeInOrder($years->take(3)->map(fn ($t) => e($t))->all(), false);
    }

    public function test_news_section_links_to_social_media_or_shows_posts(): void
    {
        $contact = Contact::first();
        $contact->forceFill(['linkedin' => 'https://www.linkedin.com/company/example-ck'])->save();
        $this->get('/')->assertSee('href="https://www.linkedin.com/company/example-ck"', false)->assertSee(SiteContent::text('news_social_text'));

        SiteContent::put(['news_mode' => 'posts']);
        $this->get('/')->assertSee(route('news-and-update'), false);
    }

    public function test_quotes_move_in_one_line_without_photos(): void
    {
        Testimony::where('status', 'published')->first()->replicate()->fill(['name' => 'Second Voice'])->save();
        $page = $this->get('/')->assertSee('ckm-voices-slide', false)->assertSee('Second Voice');
        $page->assertDontSee('testimony/testimony_4', false);

        SiteContent::put(['testimonials_layout' => 'grid']);
        $this->get('/')->assertDontSee('ckm-voices-slide', false);
    }

    public function test_call_form_has_no_agenda_field_and_still_sends(): void
    {
        Livewire::test(InquiryForm::class, ['mode' => 'call'])->assertDontSee(SiteContent::text('call_agenda'))
            ->set('full_name', 'Amani Mwita')->set('email', 'amani@example.org')->set('company_name', 'Example')->set('details', 'Hello')
            ->call('submit')->assertHasNoErrors()->assertSet('submitted', true);
        $this->assertStringNotContainsString('Focus:', BusinessInquiry::latest('id')->first()->business_summary);
    }

    public function test_policy_links_open_the_uploaded_pdf(): void
    {
        Storage::fake('public');
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org'])->setRelation('role', Role::administrator()));

        Livewire::test(ScreenTexts::class, ['screen' => 'settings'])->call('edit', 'Policy documents (PDF)')
            ->set('uploads.policy_file_1', UploadedFile::fake()->create('photo.jpg', 20, 'image/jpeg'))->call('save')->assertHasErrors('uploads.policy_file_1')
            ->set('uploads.policy_file_1', UploadedFile::fake()->create('Privacy Notice.pdf', 40, 'application/pdf'))->call('save')->assertHasNoErrors();

        $path = SiteContent::text('policy_file_1');
        $this->assertStringStartsWith('documents/privacy-notice-', $path);
        Storage::disk('public')->assertExists($path);
        $this->get('/contact-us')->assertSee('href="'.asset('storage/'.$path).'"', false);

        Livewire::test(ScreenTexts::class, ['screen' => 'settings'])->call('edit', 'Policy documents (PDF)')->set('removed.policy_file_1', true)->call('save');
        $this->assertSame('', SiteContent::text('policy_file_1'));
        Storage::disk('public')->assertMissing($path);
    }
}
