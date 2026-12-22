<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_an_unknown_arabic_url_shows_the_branded_arabic_not_found_page(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee(__('site.errors.404.title', [], 'ar'))
            ->assertSee('href="'.url('/work').'"', false)
            ->assertSee('ibrahim-wordmark-horizontal-on-light.svg', false);
    }

    public function test_an_unknown_english_url_shows_the_branded_english_not_found_page(): void
    {
        $this->get('/en/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false)
            ->assertSee(__('site.errors.404.title', [], 'en'))
            ->assertSee('href="'.url('/en/writing').'"', false);
    }

    public function test_the_server_error_and_maintenance_pages_render_without_the_database(): void
    {
        foreach ([500, 503] as $code) {
            $html = view('errors.'.$code)->render();

            $this->assertStringContainsString(__('site.errors.'.$code.'.title', [], 'ar'), $html);
            $this->assertStringNotContainsString(url('/work'), $html);
        }
    }
}
