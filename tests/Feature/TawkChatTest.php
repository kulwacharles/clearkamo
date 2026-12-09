<?php

namespace Tests\Feature;

use App\Livewire\Admin\ScreenTexts;
use App\Livewire\AdminChat;
use App\Models\SiteContent;
use App\Models\User;
use App\Support\Tawk;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Livewire\Livewire;
use Tests\TestCase;

class TawkChatTest extends TestCase
{
    use DatabaseTransactions;

    private const ID = '0123456789abcdef01234567';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.tawk.enabled' => false]);
        SiteContent::put(['chat_mode' => 'tawk', 'tawk_code' => '', 'chat_button' => 'Chat with us']);
    }

    private function admin(): void
    {
        $this->actingAs((new User)->forceFill(['id' => 999999, 'name' => 'Admin', 'email' => 'admin@example.org'])->setRelation('role', \App\Models\Role::administrator()));
    }

    public function test_our_own_chat_stays_until_tawk_is_connected(): void
    {
        $this->get('/')->assertOk()->assertDontSee('embed.tawk.to')->assertSee('chat-float-btn', false);
    }

    public function test_the_admin_connects_tawk_with_a_link_or_the_widget_code(): void
    {
        $this->admin();
        $script = "<script>s1.src='https://embed.tawk.to/".self::ID."/1hwidget9';</script>";
        foreach (['https://tawk.to/chat/'.self::ID.'/1hwidget9', $script, self::ID.'/1hwidget9'] as $code) {
            SiteContent::put(['tawk_code' => '', 'chat_mode' => 'own']);
            Livewire::test(ScreenTexts::class, ['screen' => 'chat'])->call('edit', 'Which chat visitors use')->set('values.tawk_code', $code)->call('save')->assertHasNoErrors();
            $this->assertSame('https://tawk.to/chat/'.self::ID.'/1hwidget9', SiteContent::text('tawk_code'));
        }
        foreach (['/', '/projects', '/contact-us'] as $url) {
            $this->get($url)->assertSee('https://embed.tawk.to/'.self::ID.'/1hwidget9', false)->assertDontSee('chat-float-btn', false);
        }
        Livewire::test(AdminChat::class)->assertSee('Visitors use Tawk.to');
        $this->get('/admin/chat')->assertOk()->assertDontSee('embed.tawk.to');
    }

    public function test_other_code_is_refused(): void
    {
        $this->admin();
        foreach (['hello', 'https://evil.example/x.js', 'https://embed.tawk.to/short/x', '"><script>alert(1)</script>'] as $code) {
            Livewire::test(ScreenTexts::class, ['screen' => 'chat'])->set('values.tawk_code', $code)->call('save')->assertHasErrors('values.tawk_code');
        }
        $this->assertNull(Tawk::parse('https://embed.tawk.to/'.self::ID.'/"onload=x'));
    }

    public function test_chat_can_be_switched_back_or_off(): void
    {
        SiteContent::put(['tawk_code' => 'https://tawk.to/chat/'.self::ID.'/default', 'chat_mode' => 'own']);
        $this->get('/')->assertSee('chat-float-btn', false)->assertDontSee('embed.tawk.to');
        SiteContent::put(['chat_mode' => 'off']);
        $this->get('/')->assertDontSee('chat-float-btn', false)->assertDontSee('embed.tawk.to')->assertDontSee('ckm-chatbtn', false);
    }

    public function test_ids_from_the_environment_still_work(): void
    {
        config(['services.tawk' => ['enabled' => true, 'property_id' => self::ID, 'widget_id' => 'default']]);
        $this->get('/')->assertSee('https://embed.tawk.to/'.self::ID.'/default', false);
    }

    public function test_the_contact_section_has_a_chat_button(): void
    {
        $this->get('/contact-us')->assertSee('ckm-chatbtn', false)->assertSee('Chat with us');
        SiteContent::put(['chat_button' => '']);
        $this->get('/contact-us')->assertDontSee('ckm-chatbtn', false);
    }

    public function test_choosing_tawk_without_a_link_explains_what_is_missing(): void
    {
        $this->admin();
        Livewire::test(ScreenTexts::class, ['screen' => 'chat'])->call('edit', 'Which chat visitors use')->set('values.chat_mode', 'tawk')->set('values.tawk_code', '')
            ->call('save')->assertHasErrors('values.tawk_code')->assertSee('Paste your Tawk.to Direct Chat Link');
    }

    public function test_saving_updates_the_status_without_reloading(): void
    {
        $this->admin();
        SiteContent::put(['chat_mode' => 'own']);
        Livewire::test(ScreenTexts::class, ['screen' => 'chat'])->dispatch('edit-texts', group: 'Which chat visitors use')->assertSet('group', 'Which chat visitors use')
            ->set('values.tawk_code', 'https://tawk.to/chat/'.self::ID.'/default')->call('save')->assertHasNoErrors()->assertDispatched('texts-saved');
        $this->assertSame('tawk', SiteContent::text('chat_mode'));
        Livewire::test(AdminChat::class)->dispatch('texts-saved')->assertSee('Visitors use Tawk.to');
    }
}
