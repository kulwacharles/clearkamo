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

    public function test_news_section_shows_social_media_icons_or_posts(): void
    {
        SiteContent::put(['social_tiktok_url' => 'https://www.tiktok.com/@example-ck', 'social_tiktok_show' => '1', 'social_pinterest_url' => 'https://www.pinterest.com/example-ck', 'social_pinterest_show' => '0']);
        $page = $this->get('/')->assertSee('href="https://www.tiktok.com/@example-ck"', false)->assertSee('aria-label="TikTok', false)
            ->assertDontSee('https://www.pinterest.com/example-ck', false)->assertSee(SiteContent::text('news_social_text'));
        $this->assertSame(2, substr_count($page->getContent(), 'href="https://www.tiktok.com/@example-ck"'), 'Icons show in the news section and in the footer.');

        SiteContent::put(['news_mode' => 'posts']);
        $this->get('/')->assertSee(route('news-and-update'), false);
    }

    public function test_admin_adds_a_link_and_switches_each_platform_on_or_off(): void
    {
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org'])->setRelation('role', Role::administrator()));
        $this->get(route('admin.social-media'))->assertOk()->assertSee('TikTok')->assertSee('Threads')->assertSee('WhatsApp')->assertSee('Snapchat');

        $screen = Livewire::test(\App\Livewire\Admin\SocialMedia::class)->call('edit', 'threads')
            ->set('url', 'javascript:alert(1)')->call('save')->assertHasErrors('url')
            ->set('url', '')->set('show', true)->call('save')->assertHasErrors('url')
            ->set('url', 'https://www.threads.net/@example-ck')->set('show', true)->call('save')->assertHasNoErrors();
        $this->assertArrayHasKey('threads', \App\Support\Social::links());

        $screen->call('toggle', 'threads');
        $this->assertArrayNotHasKey('threads', \App\Support\Social::links());
        $this->get('/')->assertDontSee('threads.net/@example-ck', false);

        $screen->call('toggle', 'threads');
        $this->get('/')->assertSee('href="https://www.threads.net/@example-ck"', false);

        // By default the logos sit beside the heading; the admin can switch to photo cards instead:
        // a photo (its own, or one of the website's) behind the logo, with its text.
        $this->get('/')->assertSee('ckm-social is-inline', false)->assertDontSee('ckm-social-card ', false);
        SiteContent::put(['news_social_style' => 'cards']);
        \Illuminate\Support\Facades\Storage::fake('public');
        $screen->call('edit', 'threads')->set('post', 'Our field visit this week')
            ->set('photo', \Illuminate\Http\UploadedFile::fake()->image('post.jpg', 800, 600))->call('save')->assertHasNoErrors();
        $photo = SiteContent::text('social_threads_photo');
        $this->assertStringStartsWith('social/', $photo);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($photo);
        $this->get('/')->assertSee('ckm-social-card is-threads', false)->assertSee('Our field visit this week')->assertSee($photo, false);

        $screen->call('edit', 'threads')->set('removePhoto', true)->call('save');
        $this->assertSame('', SiteContent::text('social_threads_photo'));
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing($photo);

        // A role without the screen cannot open it.
        $this->actingAs(User::factory()->create(['role_id' => Role::create(['name' => 'Only news '.uniqid(), 'permissions' => ['content.blogs']])->id]));
        $this->get(route('admin.social-media'))->assertForbidden();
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
