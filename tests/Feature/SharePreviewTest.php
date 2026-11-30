<?php

namespace Tests\Feature;

use Tests\TestCase;

class SharePreviewTest extends TestCase
{
    public function test_every_page_shares_the_road_icon(): void
    {
        [$width, $height] = getimagesize(public_path('assets/img/og-image.png'));
        $this->assertSame([1200, 630], [$width, $height]);

        foreach (['/', '/about-us', '/services', '/projects', '/publications', '/contact-us', '/news-and-updates'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertMatchesRegularExpression('~property="og:image" content="https?://[^"]+/assets/img/og-image\.png\?v=[a-f0-9]{8}"~', $html, $path);
            $this->assertSame(1, substr_count($html, 'property="og:image"'), $path);
            $this->assertStringContainsString('name="twitter:card" content="summary_large_image"', $html, $path);
        }
    }
}
