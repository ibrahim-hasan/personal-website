<?php

namespace Tests\Feature\Frontend;

use App\Models\Setting;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicInteractionAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ServiceSeeder::class);
        $this->seed(ProjectSeeder::class);
        $this->seed(ArticleSeeder::class);
    }

    public function test_public_interactions_render_keyboard_and_semantic_contracts(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('class="precision-stage hero-enter"', false)
            ->assertDontSee('precision-stage__note', false)
            ->assertSee('data-hero-video', false)
            ->assertSee('data-hero-video-toggle', false)
            ->assertSee('aria-controls="homepage-hero-video"', false)
            ->assertSee('Play video', false)
            ->assertSee('data-hero-video-finale', false)
            ->assertSee('data-hero-video-replay', false)
            ->assertSee('class="precision-stage__poster"', false)
            ->assertSee('aria-hidden="true" inert', false)
            ->assertSee('data-back-to-top', false)
            ->assertSee('data-back-to-top-safe-zone', false)
            ->assertSee('aria-hidden="true" tabindex="-1"', false)
            ->assertSee('Back to top', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('data-webm-src-high', false)
            ->assertSee('data-mp4-src-high', false)
            ->assertSee('data-webm-src-compact', false)
            ->assertSee('data-mp4-src-compact', false)
            ->assertSee('preload="none"', false)
            ->assertDontSee('<source ', false)
            ->assertSee('x-ref="menuToggle"', false)
            ->assertDontSee('<dialog', false)
            ->assertSee('x-ref="mobileMenu"', false)
            ->assertDontSee('@close="handleNativeClose()"', false)
            ->assertDontSee('@cancel.prevent="close()"', false)
            ->assertDontSee('data-mobile-menu-initial-focus', false)
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-modal="true"', false)
            ->assertDontSee('data-theme-toggle', false)
            ->assertSee('<noscript>', false)
            ->assertSee('class="site-nav__noscript"', false)
            ->assertSee('@keydown.tab="trapFocus($event)"', false);

        $this->get('/en/services')
            ->assertOk()
            ->assertSee('data-uses-livewire="false"', false)
            ->assertSee('class="service-index"', false)
            ->assertSee('data-service-hub', false)
            ->assertSee('data-service-hub-link', false)
            ->assertSee('data-service-hub-section', false)
            ->assertSee('id="service-ai-adoption"', false)
            ->assertSee('data-analytics-ui-location="services_hub"', false)
            ->assertDontSee('x-data="serviceTabs(', false)
            ->assertDontSee('x-text="current()', false)
            ->assertDontSee('role="tablist"', false)
            ->assertDontSee('role="tabpanel"', false)
            ->assertDontSee('livewire.min.js', false);

        $this->get('/en/work')
            ->assertOk()
            ->assertSee('class="filter-bar-shell" data-overflow-rail', false)
            ->assertSee('data-overflow-rail-previous', false)
            ->assertSee('data-overflow-rail-next', false)
            ->assertSee('class="filter-bar"', false)
            ->assertSee('?lens=', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('class="filter-bar__arrow"', false)
            ->assertSee('class="case-study__identity"', false)
            ->assertSee('class="case-study__brand"', false)
            ->assertDontSee('class="media-placeholder', false)
            ->assertDontSee('class="project-brand"', false)
            ->assertDontSee('<figcaption>', false);

        $this->get('/en/writing')
            ->assertOk()
            ->assertSee('class="filter-bar-shell" data-overflow-rail', false)
            ->assertSee('data-overflow-rail-previous', false)
            ->assertSee('data-overflow-rail-next', false)
            ->assertSee('?topic=', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('class="filter-bar__arrow"', false)
            ->assertSee('Show more topics', false)
            ->assertDontSee('x-show="matches(', false)
            ->assertDontSee('class="statement-band"', false)
            ->assertSee('class="publication-row__meta"', false)
            ->assertSee('class="publication-row__kind"', false)
            ->assertSee('wire:navigate class="featured-essay"', false)
            ->assertSee('decoding="async"', false);

        $writing = $this->readProjectFile('resources/views/website/writing.blade.php');

        $this->assertMatchesRegularExpression(
            '/href="\{\{ \$article\[\'url\'\] \}\}"\s+wire:navigate\s+class="publication-row"/s',
            $writing,
        );

        $home = $this->readProjectFile('resources/views/website/home.blade.php');
        $library = $this->readProjectFile('resources/views/website/reader-library.blade.php');

        $this->assertDoesNotMatchRegularExpression('/<video\b(?:(?!>).)*\ssrc\s*=/s', $home);
        $this->assertStringContainsString('href="{{ $audioArticle[\'url\'] }}" wire:navigate', $home);
        $this->assertStringContainsString('href="{{ $article[\'url\'] }}" wire:navigate class="writing-row', $home);
        $this->assertStringContainsString('href="{{ $article[\'url\'] }}" wire:navigate class="grid', $library);

        $about = $this->readProjectFile('resources/views/website/about.blade.php');

        $this->assertStringContainsString('aria-labelledby="about-current-work-title"', $about);
        $this->assertStringContainsString('class="about-current-work__list"', $about);
        $this->assertStringContainsString('@foreach ($companies as $company)', $about);
        $this->assertStringNotContainsString("@switch(\$lens['id'])", $about);
    }

    public function test_public_analytics_instruments_consultation_language_and_direct_contact_paths_without_contact_values(): void
    {
        Setting::setValue('contact_phone', '+90 555 123 45 67', 'contact');
        Setting::setValue('whatsapp_number', '+90 555 765 43 21', 'contact');

        $this->get('/en')
            ->assertOk()
            ->assertSee('data-analytics-ui-location="home_hero_primary"', false)
            ->assertSee('data-analytics-ui-location="home_hero_secondary"', false)
            ->assertSee('data-analytics-ui-location="home_hero_finale"', false)
            ->assertSee('data-analytics-ui-location="navigation"', false)
            ->assertSee('data-analytics-ui-location="mobile_menu"', false)
            ->assertSee('data-analytics-ui-location="footer_cta"', false)
            ->assertSee('data-analytics-ui-location="footer_contact"', false)
            ->assertSee('data-analytics-ui-location="decision_room_direct"', false)
            ->assertSee('data-analytics-event="language_switch"', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('data-analytics-ui-location="navigation"', false)
            ->assertSee('data-analytics-ui-location="mobile_menu"', false)
            ->assertSee('data-analytics-event="language_switch"', false);

        $this->get('/en/contact')
            ->assertOk()
            ->assertSee('data-analytics-event="direct_contact_click"', false)
            ->assertSee('data-analytics-ui-location="contact_channels"', false)
            ->assertSee('data-analytics-destination-category="direct_contact"', false)
            ->assertSee('data-analytics-contact-channel="email"', false)
            ->assertSee('data-analytics-contact-channel="linkedin"', false)
            ->assertSee('data-analytics-contact-channel="phone"', false)
            ->assertSee('data-analytics-contact-channel="whatsapp"', false)
            ->assertDontSee('data-analytics-contact-url', false);

        $analytics = $this->readProjectFile('resources/js/google-analytics.js');
        $emptyState = $this->readProjectFile('resources/views/components/partials/content-empty.blade.php');
        $article = $this->readProjectFile('resources/views/website/article.blade.php');
        $decisionRoom = $this->readProjectFile('resources/views/livewire/website/decision-room.blade.php');
        $work = $this->readProjectFile('resources/views/website/work.blade.php');

        $this->assertStringContainsString("'home_hero_primary'", $analytics);
        $this->assertStringContainsString("'home_hero_finale'", $analytics);
        $this->assertStringContainsString("'phone'", $analytics);
        $this->assertStringContainsString('data-analytics-event="{{ $analyticsEvent }}"', $emptyState);
        $this->assertStringContainsString('data-analytics-ui-location="{{ $analyticsUiLocation }}"', $emptyState);
        $this->assertStringContainsString('data-analytics-event="article_related_click"', $article);
        $this->assertStringContainsString('data-analytics-ui-location="decision_room_completion"', $decisionRoom);
        $this->assertStringContainsString('data-analytics-ui-location="work_services"', $work);
        $this->assertStringContainsString("'work_services'", $analytics);
        $this->assertStringNotContainsString('data-analytics-contact-url', $analytics);
        $this->assertStringNotContainsString('data-analytics-contact-value', $analytics);
    }

    public function test_motion_preserves_content_and_responsive_controls_remain_contained(): void
    {
        $css = $this->readProjectFile('resources/css/app.css');
        $javascript = $this->readProjectFile('resources/js/app.js');
        $heroVideo = $this->readProjectFile('resources/js/hero-video.js');

        $this->assertMatchesRegularExpression('/\.writing-section\s*\{[^}]*background:\s*#ded3ea;/s', $css);
        $this->assertMatchesRegularExpression(
            '/\.experience-trajectory__grid\s*\{[^}]*padding-block-end:\s*clamp\(4\.5rem, 10vw, 7rem\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.decision-room-band\s*\{[^}]*color:\s*var\(--color-ink\);/s',
            $css,
        );
        $this->assertDoesNotMatchRegularExpression(
            "/html\\[dir='rtl'\\]\\.motion-capable \\[data-reveal='step'\\]/s",
            $css,
        );

        $this->assertMatchesRegularExpression(
            '/\.motion-capable \[data-reveal\]\s*\{[^}]*opacity:\s*1;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 63\.999rem\)\s*\{.*?\.precision-stage\s*\{[^}]*width:\s*min\(100%, 22\.5rem\);[^}]*overflow:\s*clip;/s',
            $css,
        );
        $this->assertMatchesRegularExpression('/\.filter-bar\s*\{[^}]*overflow-x:\s*auto;/s', $css);
        $this->assertStringContainsString('window.scrollTo({', $javascript);
        $this->assertStringContainsString("control.classList.toggle('is-visible', shouldShow)", $javascript);
        $this->assertMatchesRegularExpression('/\.filter-bar-shell\s*\{[^}]*width:\s*100%;[^}]*display:\s*flex;/s', $css);
        $this->assertMatchesRegularExpression('/\.filter-bar-shell > \.filter-bar\s*\{[^}]*flex:\s*1 1 auto;[^}]*min-width:\s*0;/s', $css);
        $this->assertMatchesRegularExpression('/\.filter-bar__arrow\s*\{[^}]*width:\s*2\.75rem;[^}]*height:\s*2\.75rem;/s', $css);
        $this->assertMatchesRegularExpression('/\.work-archive__toolbar\s*\{[^}]*align-items:\s*center;[^}]*gap:\s*0\.5rem;[^}]*padding-block:\s*0\.5rem;[^}]*background:\s*var\(--color-canvas-bright\);/s', $css);
        $this->assertDoesNotMatchRegularExpression('/\.work-archive__toolbar\s*\{[^}]*backdrop-filter:/s', $css);
        $this->assertMatchesRegularExpression('/\.work-archive__toolbar > p\s*\{[^}]*font-size:\s*clamp\(0\.82rem, 0\.78rem \+ 0\.1vw, 0\.95rem\);[^}]*font-weight:\s*800;/s', $css);
        $this->assertMatchesRegularExpression('/@media \(min-width: 48rem\)\s*\{\s*\.work-archive__toolbar\s*\{[^}]*grid-template-columns:\s*max-content minmax\(0, 1fr\);[^}]*column-gap:\s*clamp\(1rem, 2vw, 2rem\);/s', $css);
        $this->assertMatchesRegularExpression('/\.filter-bar\s*\{[^}]*padding-block:\s*0\.25rem;/s', $css);
        $this->assertMatchesRegularExpression('/\.consultation-form__footer \.button-light\s*\{[^}]*flex:\s*none;[^}]*white-space:\s*nowrap;/s', $css);
        $this->assertMatchesRegularExpression('/\.site-footer__cta-layout\s*\{[^}]*grid-template-columns:\s*minmax\(0, 1fr\);[^}]*align-items:\s*start;[^}]*gap:\s*clamp\(2\.5rem, 4vw, 4\.5rem\);/s', $css);
        $this->assertMatchesRegularExpression('/\.site-footer__cta-action\s*\{[^}]*inline-size:\s*min\(100%, 22rem\);[^}]*min-block-size:\s*clamp\(4rem, 4\.5vw, 4\.5rem\);[^}]*justify-content:\s*space-between;/s', $css);
        $this->assertMatchesRegularExpression('/@media \(min-width: 64rem\)\s*\{\s*\.site-footer__cta-layout\s*\{[^}]*grid-template-columns:\s*minmax\(0, 1fr\) clamp\(18rem, 22vw, 22rem\);[^}]*align-items:\s*center;/s', $css);
        $this->assertMatchesRegularExpression('/@media \(min-width: 64rem\)\s*\{.*?\.site-footer__cta-action\s*\{[^}]*inline-size:\s*100%;[^}]*justify-self:\s*stretch;/s', $css);
        $this->assertMatchesRegularExpression(
            '/\.publication-row__meta\s*\{[^}]*align-items:\s*baseline;[^}]*gap:\s*0\.45rem 0\.7rem;/s',
            $css,
        );
        $this->assertMatchesRegularExpression('/\.publication-row__meta time,\s*\.publication-row__read-time\s*\{[^}]*color:\s*var\(--color-ink-soft\);/s', $css);
        $this->assertMatchesRegularExpression('/\.about-current-work__list\s*\{[^}]*border-block-start:\s*1px solid/s', $css);
        $this->assertMatchesRegularExpression('/\.about-current-work__list > article\s*\{[^}]*padding-block:\s*clamp\(1\.75rem, 3vw, 2\.5rem\);/s', $css);
        $this->assertMatchesRegularExpression('/\.about-current-work__role\s*\{[^}]*font-weight:\s*700;[^}]*color:\s*var\(--color-violet-700\);/s', $css);
        $this->assertMatchesRegularExpression('/\.publication-row__copy h3\s*\{[^}]*max-width:\s*48rem;[^}]*font-size:\s*calc\(clamp\(1\.65rem, 2\.8vw, 3rem\) \* var\(--heading-scale\)\);[^}]*line-height:\s*1\.1;[^}]*text-wrap:\s*pretty;/s', $css);
        $this->assertMatchesRegularExpression("/html\\[dir='rtl'\\] \\.publication-row__copy h3\\s*\\{[^}]*line-height:\\s*1\\.18;[^}]*letter-spacing:\\s*0;/s", $css);
        $this->assertStringContainsString('class="publication-row__read-time"', $this->readProjectFile('resources/views/website/writing.blade.php'));
        $this->assertMatchesRegularExpression('/\.publication-row\s*\{[^}]*padding-inline:\s*var\(--publication-row-inline\);/s', $css);
        $this->assertMatchesRegularExpression('/\.publication-row::before,\s*\.publication-row:last-child::after\s*\{[^}]*inset-inline:\s*0;/s', $css);
        $this->assertDoesNotMatchRegularExpression('/\.publication-library__toolbar\s*\{[^}]*border-bottom:/s', $css);
        $this->assertStringContainsString(
            'data-reveal="editorial-row"',
            $this->readProjectFile('resources/views/website/writing.blade.php'),
        );
        $this->assertStringContainsString(
            'class="writing-row__content"',
            $this->readProjectFile('resources/views/website/home.blade.php'),
        );
        $this->assertMatchesRegularExpression(
            "/\[data-reveal='editorial-row'\]\s*\{[^}]*translate:\s*0;[^}]*transition:\s*none;/s",
            $css,
        );
        $this->assertMatchesRegularExpression(
            "/\[data-reveal='editorial-row'\] > \.publication-row__copy[^}]*\{[^}]*translate:\s*0 1\.5rem;/s",
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 72rem\)\s*\{\s*\.publication-intro__grid\s*\{[^}]*grid-template-columns:/s',
            $css,
        );
        $this->assertDoesNotMatchRegularExpression(
            '/@media \(min-width: 48rem\)\s*\{\s*\.publication-intro__grid\s*\{/s',
            $css,
        );
        $this->assertMatchesRegularExpression('/\.featured-essay\s*\{[^}]*min-width:\s*0;/s', $css);
        $this->assertMatchesRegularExpression('/\.featured-essay\s*\{[^}]*border-block-end:\s*1px solid/s', $css);
        $this->assertDoesNotMatchRegularExpression('/\.featured-essay\s*\{[^}]*border-block:\s*/s', $css);
        $this->assertMatchesRegularExpression('/\.featured-essay__copy h2\s*\{[^}]*max-width:\s*none;[^}]*font-size:\s*calc\(clamp\(2rem, 3vw, 3\.2rem\) \* var\(--heading-scale\)\);[^}]*line-height:\s*1\.1;[^}]*text-wrap:\s*pretty;/s', $css);
        $this->assertMatchesRegularExpression("/html\\[dir='rtl'\\] \\.featured-essay__copy h2\\s*\\{[^}]*line-height:\\s*1\\.18;[^}]*letter-spacing:\\s*0;/s", $css);
        $this->assertMatchesRegularExpression(
            '/\.case-study__brand\s*\{[^}]*width:\s*7rem;[^}]*height:\s*4rem;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.case-study__brand img\s*\{[^}]*max-width:\s*5\.5rem;[^}]*max-height:\s*2\.35rem;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.about-teaser__portrait\s*\{[^}]*padding:\s*var\(--portrait-gutter\);[^}]*background-color:\s*var\(--color-ink\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.about-teaser__portrait::before\s*\{[^}]*position:\s*absolute;[^}]*inset:\s*0;[^}]*pointer-events:\s*none;[^}]*opacity:\s*0\.08;[^}]*background-image:\s*var\(--brand-pattern-white-image\)(?:,\s*var\(--brand-pattern-white-image\))+;[^}]*background-repeat:\s*no-repeat;/s',
            $css,
        );
        $this->assertStringNotContainsString('--portrait-rail', $css);
        $this->assertMatchesRegularExpression(
            '/\.about-teaser__portrait > img\s*\{[^}]*translate:\s*none;[^}]*filter:\s*none;/s',
            $css,
        );
        $this->assertStringContainsString(
            'class="about-teaser__portrait" data-reveal="media"',
            $this->readProjectFile('resources/views/website/home.blade.php'),
        );
        $this->assertMatchesRegularExpression(
            '/\.article-prose__closing > span\s*\{[^}]*width:\s*0\.85rem;[^}]*height:\s*0\.85rem;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 63\.999rem\)\s*\{\s*\.related-writing__heading\s*\{[^}]*flex-direction:\s*column;[^}]*align-items:\s*start;/s',
            $css,
        );
        $this->assertMatchesRegularExpression('/\.text-link\s*\{[^}]*display:\s*inline-flex;/s', $css);
        $this->assertMatchesRegularExpression(
            '/\.writing-row__arrow\s*\{[^}]*transition:\s*translate 260ms var\(--ease-out-quint\);/s',
            $css,
        );
        $this->assertDoesNotMatchRegularExpression(
            '/writing-row--link:hover \.writing-row__arrow\s*\{[^}]*rotate:/s',
            $css,
        );
        $this->assertStringContainsString('const initializeOverflowRails = (signal)', $javascript);
        $this->assertStringContainsString("'[data-overflow-rail]'", $javascript);
        $this->assertStringContainsString('new IntersectionObserver', $javascript);
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 64rem\)\s*\{\s*\.case-study\s*\{[^}]*grid-template-columns:/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.case-study__story\s*\{[^}]*grid-column:\s*1 \/ -1;[^}]*grid-template-columns:\s*repeat\(3, minmax\(0, 1fr\)\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            "/\[data-reveal='copy'\]\s*\{[^}]*translate:\s*0 1\.75rem;/s",
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.precision-stage__video\s*\{[^}]*object-fit:\s*cover;[^}]*object-position:\s*center;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.precision-stage__poster\s*\{[^}]*object-fit:\s*cover;[^}]*opacity 700ms ease;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.precision-stage__media\.is-playing \.precision-stage__video\s*\{[^}]*opacity:\s*1;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.precision-stage__playback\s*\{[^}]*min-height:\s*2\.75rem;[^}]*display:\s*inline-flex;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 64rem\)\s*\{.*?\.precision-stage\s*\{[^}]*width:\s*min\(100%, 24rem\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.precision-hero__grid\s*\{[^}]*position:\s*relative;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.precision-hero__orbit\s*\{[^}]*inset-block-start:\s*5rem;[^}]*left:\s*-2\.25rem;/s',
            $css,
        );
        $this->assertStringNotContainsString('precision-stage__orbit', $css);
        $this->assertStringContainsString('connection?.saveData === true', $heroVideo);
        $this->assertStringContainsString("['slow-2g', '2g', '3g']", $heroVideo);
        $this->assertStringContainsString('shouldUseHighQualityVideo', $heroVideo);
        $this->assertStringContainsString('video.dataset.webmSrcHigh', $heroVideo);
        $this->assertStringContainsString('video.dataset.webmSrcCompact', $heroVideo);
        $this->assertStringContainsString("document.documentElement.classList.contains('cookie-consent-visible')", $javascript);
        $this->assertStringContainsString("window.addEventListener('cookie-consent-visibility-changed'", $javascript);
        $this->assertStringContainsString("documentObject.querySelectorAll('[data-hero-video]')", $heroVideo);
        $this->assertStringContainsString("windowObject.sessionStorage.setItem(guestSeenKey, 'true')", $heroVideo);
        $this->assertStringContainsString("stage?.classList.add('is-playing')", $heroVideo);
        $this->assertStringContainsString("stage.classList.remove('is-playing')", $heroVideo);
        $this->assertStringContainsString('video.dataset.viewedUrl', $heroVideo);
        $this->assertStringContainsString("method: 'POST'", $heroVideo);
        $this->assertStringContainsString('await playVideo()', $heroVideo);
        $this->assertStringContainsString('video.canPlayType', $heroVideo);
        $this->assertStringContainsString('video.load()', $heroVideo);
        $this->assertStringContainsString("await import('alpinejs')", $javascript);
        $this->assertStringContainsString("document.documentElement.dataset.usesLivewire === 'true'", $javascript);
        $this->assertStringNotContainsString('autoplayDelay', $heroVideo);
        $this->assertStringNotContainsString('requestIdleCallback', $heroVideo);
        $this->assertStringNotContainsString('IntersectionObserver', $heroVideo);
        $this->assertStringContainsString("video.addEventListener('ended', () =>", $heroVideo);
        $this->assertStringContainsString("stage?.classList.add('is-complete')", $heroVideo);
        $this->assertStringContainsString("finale?.removeAttribute('inert')", $heroVideo);
        $this->assertStringContainsString('video.loop = false', $heroVideo);
        $this->assertStringContainsString("playback?.addEventListener('click'", $heroVideo);
        $this->assertStringNotContainsString('let userPaused = false', $heroVideo);
        $this->assertStringContainsString("document.querySelector('[data-site-audio-player]')", $javascript);
        $this->assertStringContainsString('let isPlayerOpen = false', $this->readProjectFile('resources/js/article-reader.js'));
        $this->assertStringContainsString('setPlayerVisibility(isPlayerOpen)', $this->readProjectFile('resources/js/article-reader.js'));
        $this->assertStringContainsString('isPlayerOpen = false', $this->readProjectFile('resources/js/article-reader.js'));
        $this->assertStringNotContainsString('setPlayerVisibility(playing)', $this->readProjectFile('resources/js/article-reader.js'));
        $this->assertStringContainsString("document.querySelector('[data-back-to-top-safe-zone]')", $javascript);
        $this->assertStringContainsString('const initializeViewportStack = (signal)', $javascript);
        $this->assertStringContainsString("'--viewport-consent-height'", $javascript);
        $this->assertStringContainsString('new ResizeObserver(queueUpdate)', $javascript);
        $this->assertStringContainsString('new MutationObserver(queueUpdate)', $javascript);
        $this->assertStringContainsString('window.visualViewport', $javascript);
        $this->assertStringNotContainsString('Math.max(audioOffset, footerOffset)', $javascript);
        $this->assertStringContainsString("control.style.setProperty('--floating-footer-offset'", $javascript);
        $this->assertStringContainsString('new ResizeObserver(updateFloatingOffset)', $javascript);
        $this->assertStringContainsString("window.matchMedia('(prefers-reduced-motion: reduce)').matches", $javascript);
        $this->assertStringContainsString("element.classList.add('is-magnetic-active')", $javascript);
        $this->assertStringContainsString('window.requestAnimationFrame(updatePosition)', $javascript);
        $this->assertStringContainsString('@continue(current_locale() === $locale)', $this->readProjectFile('resources/views/components/partials/navbar.blade.php'));
        $this->assertStringContainsString('class="language-switch__action"', $this->readProjectFile('resources/views/components/partials/navbar.blade.php'));
        $this->assertStringNotContainsString('auth()->user()->email', $this->readProjectFile('resources/views/components/partials/navbar.blade.php'));
        $this->assertStringNotContainsString('x-phosphor-translate', $this->readProjectFile('resources/views/components/partials/navbar.blade.php'));
        $this->assertMatchesRegularExpression(
            "/\\.language-switch__action:lang\\(ar\\)\\s*\\{[^}]*font-family:\\s*'Thmanyah Sans', 'Noto Sans'[^}]*font-weight:\\s*700;/s",
            $css,
        );
        $this->assertMatchesRegularExpression('/\.button-primary,[^{]+\{[^}]*border-radius:\s*var\(--control-radius\);/s', $css);
        $this->assertStringNotContainsString('heroStage', $javascript);
        $this->assertStringNotContainsString('precision-stage__control', $css);
        $this->assertStringContainsString('clip-path: inset(-0.3em -0.08em -0.4em -0.08em)', $css);
        $this->assertMatchesRegularExpression(
            "/html\\[lang='en'\\] \\.decision-room__title\\s*\\{[^}]*max-width:\\s*100%;[^}]*font-size:\\s*calc\\(clamp\\(2rem, 3vw, 3rem\\) \\* var\\(--heading-scale\\)\\);/s",
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\\.decision-room-band\\s*\\{[^}]*background:\\s*var\\(--color-canvas-deep\\);/s',
            $css,
        );
        $this->assertStringNotContainsString('linear-gradient(90deg, transparent 49.9%', $css);
        $this->assertMatchesRegularExpression(
            '/\.hero-sequence__steps::before\s*\{[^}]*background:\s*linear-gradient/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.experience-stage::after\s*\{[^}]*inset-inline:\s*0;[^}]*width:\s*100%;[^}]*background-size:\s*0 1px, 100% 1px;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.experience-stage\.is-revealed::after\s*\{[^}]*background-size:\s*4\.5rem 1px, 100% 1px;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.site-nav\s*\{[^}]*border-bottom:\s*1px solid transparent;[^}]*transition:\s*border-color 220ms ease, background-color 220ms ease;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.site-nav--scrolled\s*\{[^}]*border-bottom-color:/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 63\.999rem\)\s*\{.*?\.manifesto-section__grid\s*\{[^}]*min-height:\s*auto;/s',
            $css,
        );
        $this->assertStringNotContainsString('%3Ccircle', $css);
        $this->assertStringContainsString("url('../../public/images/brand/ibrahim-pattern-ink-violet.svg')", $css);
        $this->assertStringContainsString("url('../../public/images/brand/ibrahim-pattern-ink.svg')", $css);
        $this->assertStringContainsString("url('../../public/images/brand/ibrahim-pattern-white.svg')", $css);
        $this->assertStringNotContainsString('ibrahim-geometric-pattern.svg', $css);
        $this->assertStringNotContainsString('ibrahim-mono-pattern.svg', $css);
        $this->assertStringNotContainsString("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='640'", $css);

        $this->assertStringContainsString('frontEnhancementController?.abort()', $javascript);
        $this->assertStringContainsString('new AbortController()', $javascript);
        $this->assertStringContainsString('revealObserver?.disconnect()', $javascript);
        $this->assertStringContainsString('{ passive: true, signal }', $javascript);
        $this->assertStringContainsString('const initializeAccessibleDialogs = (signal)', $javascript);
        $this->assertStringContainsString('dialog.showModal()', $javascript);
        $this->assertStringContainsString("event.key !== 'Tab'", $javascript);
        $this->assertStringContainsString('const initializeArticleReadingProgress = (signal)', $javascript);
        $this->assertStringContainsString('window.Livewire?.find(componentId)?.updateProgress', $javascript);
        $this->assertStringContainsString('initializeAccessibleDialogs(frontEnhancementController.signal)', $javascript);
        $this->assertStringContainsString('initializeArticleReadingProgress(frontEnhancementController.signal)', $javascript);

        $this->assertStringNotContainsString('architectural-braid', $css);
        $this->assertStringNotContainsString('data-pattern-motion', $javascript);

        $atharProof = $this->readProjectFile('resources/views/components/athar/proof.blade.php');

        $this->assertStringContainsString('lang="{{ $card[\'locale\'] }}"', $atharProof);
        $this->assertStringContainsString('dir="{{ $card[\'locale\'] === \'ar\' ? \'rtl\' : \'ltr\' }}"', $atharProof);

        $navbar = $this->readProjectFile('resources/views/components/partials/navbar.blade.php');

        $this->assertSame(2, substr_count($navbar, 'data-no-navigate'));
        $this->assertDoesNotMatchRegularExpression('/localized_current_url\([^)]*\)[^>]*wire:navigate/', $navbar);
        $this->assertStringContainsString('ibrahim-wordmark-horizontal-on-light.svg', $navbar);
        $this->assertStringContainsString('ibrahim-wordmark-horizontal-on-dark.svg', $navbar);
        $this->assertStringContainsString('brand-mark__logo-image--on-light', $navbar);
        $this->assertStringContainsString('brand-mark__logo-image--on-dark', $navbar);

        foreach ([
            'resources/views/components/partials/footer.blade.php',
            'resources/views/components/layouts/athar.blade.php',
        ] as $path) {
            $brandSurface = $this->readProjectFile($path);

            $this->assertStringContainsString('ibrahim-wordmark-horizontal-on-dark.svg', $brandSurface);
            $this->assertStringContainsString('aria-label="{{ __(\'site.brand.home_aria\') }}"', $brandSurface);
        }
    }

    public function test_service_and_article_relationship_arrows_remain_directional_in_rtl(): void
    {
        $services = $this->readProjectFile('resources/views/website/services.blade.php');
        $article = $this->readProjectFile('resources/views/website/article.blade.php');
        $css = $this->readProjectFile('resources/css/app.css');

        $this->assertSame(
            2,
            substr_count($services, '<x-phosphor-arrow-up-right class="rtl:-rotate-90" aria-hidden="true" />'),
        );
        $this->assertSame(
            2,
            substr_count($article, '<x-phosphor-arrow-up-right class="rtl:-rotate-90" aria-hidden="true" />'),
        );
        $this->assertMatchesRegularExpression(
            '/\.article-application__links > a > svg\s*\{[^}]*transition:\s*translate 180ms ease;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.service-hub__resource-group a:hover > svg,\s*\.article-application__links > a:hover > svg\s*\{[^}]*translate:\s*0\.2rem -0\.2rem;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            "/html\\[dir='rtl'\\] \\.service-hub__resource-group a:hover > svg,\\s*html\\[dir='rtl'\\] \\.article-application__links > a:hover > svg\\s*\\{[^}]*translate:\\s*-0\\.2rem -0\\.2rem;/s",
            $css,
        );
    }

    public function test_desktop_consultation_cta_remains_visually_primary(): void
    {
        $navbar = $this->readProjectFile('resources/views/components/partials/navbar.blade.php');
        $css = $this->readProjectFile('resources/css/app.css');

        $this->assertStringContainsString('class="site-nav__consultation button-primary"', $navbar);
        $this->assertMatchesRegularExpression(
            '/\.button-primary\s*\{[^}]*background:\s*var\(--color-violet-600\);[^}]*color:\s*var\(--color-violet-50\);/s',
            $css,
        );
    }

    public function test_narrow_navigation_has_an_ordinary_noscript_fallback(): void
    {
        $navbar = $this->readProjectFile('resources/views/components/partials/navbar.blade.php');
        $css = $this->readProjectFile('resources/css/app.css');

        $this->assertMatchesRegularExpression('/<noscript>(?<fallback>.*?)<\/noscript>/s', $navbar);
        preg_match('/<noscript>(?<fallback>.*?)<\/noscript>/s', $navbar, $matches);
        $fallback = $matches['fallback'] ?? '';

        $this->assertStringContainsString('class="site-nav__noscript"', $fallback);
        $this->assertStringContainsString("localized_route(\$link['route'])", $fallback);
        $this->assertStringContainsString("localized_route('contact')", $fallback);
        $this->assertStringContainsString("localized_route('reader.login')", $fallback);
        $this->assertStringContainsString("localized_route('reader.register')", $fallback);
        $this->assertStringContainsString("localized_route('reader.library')", $fallback);
        $this->assertStringContainsString("localized_route('reader.account')", $fallback);
        $this->assertStringContainsString('hreflang="{{ $locale }}"', $fallback);
        $this->assertStringContainsString('aria-current="page"', $fallback);
        $this->assertStringNotContainsString('wire:navigate', $fallback);
        $this->assertStringNotContainsString('@click=', $fallback);
        $this->assertStringNotContainsString('x-data', $fallback);
        $this->assertMatchesRegularExpression('/\.site-nav__noscript\s*\{[^}]*padding-block-start:\s*5rem;/s', $css);
        $this->assertDoesNotMatchRegularExpression(
            '/body:has\(\.site-nav__noscript\) \.menu-toggle/',
            $css,
            'The noscript fallback may be materialized by internal navigation while JavaScript is active; it must not hide the working mobile menu toggle.',
        );
        $this->assertMatchesRegularExpression('/@media \(min-width: 90rem\).*?\.site-nav__noscript\s*\{[^}]*display:\s*none;/s', $css);
    }

    public function test_reader_surfaces_use_the_site_palette_and_valid_landmarks(): void
    {
        $css = $this->readProjectFile('resources/css/app.css');
        $paths = [
            'resources/views/auth/reader-login.blade.php',
            'resources/views/auth/reader-register.blade.php',
            'resources/views/auth/reader-verify-email.blade.php',
            'resources/views/auth/reader-forgot-password.blade.php',
            'resources/views/auth/reader-reset-password.blade.php',
            'resources/views/website/reader-library.blade.php',
            'resources/views/website/reader-account.blade.php',
            'resources/views/livewire/website/article-community.blade.php',
        ];

        foreach ($paths as $path) {
            $markup = $this->readProjectFile($path);

            $this->assertStringNotContainsString('teal-', $markup, $path);
            $this->assertStringNotContainsString('slate-', $markup, $path);
            $this->assertStringContainsString('violet-', $markup, $path);
            $this->assertStringContainsString('text-ink', $markup, $path);
        }

        foreach (array_slice($paths, 0, 7) as $path) {
            $this->assertStringNotContainsString('<main', $this->readProjectFile($path), $path);
        }

        $navbar = $this->readProjectFile('resources/views/components/partials/navbar.blade.php');
        $account = $this->readProjectFile('resources/views/website/reader-account.blade.php');
        $library = $this->readProjectFile('resources/views/website/reader-library.blade.php');

        $this->assertStringContainsString("localized_route('reader.login')", $navbar);
        $this->assertStringContainsString("localized_route('reader.library')", $navbar);
        $this->assertStringContainsString("localized_route('reader.account')", $navbar);
        $this->assertStringContainsString('aria-controls="reader-account-menu"', $navbar);
        $this->assertStringContainsString('class="site-nav__desktop-links"', $navbar);
        $this->assertStringContainsString('class="site-nav__utility-rail"', $navbar);
        $this->assertStringContainsString('class="site-nav__account-trigger site-nav__account-trigger--authenticated"', $navbar);
        $this->assertMatchesRegularExpression(
            '/\.site-nav__utility-rail\s*\{[^}]*height:\s*3rem;[^}]*border:\s*1px solid/s',
            $this->readProjectFile('resources/css/app.css'),
        );
        $this->assertMatchesRegularExpression(
            "/\.site-nav__account-trigger\[aria-expanded='true'\]\s*\{[^}]*background:\s*var\(--color-violet-100\);/s",
            $this->readProjectFile('resources/css/app.css'),
        );
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 90rem\).*?\.site-nav__desktop-links,\s*\.site-nav__utility-rail\s*\{[^}]*display:\s*flex;/s',
            $this->readProjectFile('resources/css/app.css'),
        );
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 90rem\).*?\.site-nav__desktop-links\s*\{[^}]*gap:\s*clamp\(1rem, 1\.5vw, 1\.5rem\);/s',
            $this->readProjectFile('resources/css/app.css'),
        );
        $this->assertDoesNotMatchRegularExpression(
            "/html\\[dir='ltr'\\] \\.site-nav__desktop-links\\s*\\{[^}]*gap:/s",
            $this->readProjectFile('resources/css/app.css'),
        );
        $this->assertStringContainsString("localized_route('reader.account.destroy')", $account);
        $this->assertStringContainsString('autocomplete="current-password"', $account);
        $this->assertStringContainsString("@method('DELETE')", $account);
        $this->assertStringContainsString('robots="noindex, nofollow, noarchive, noimageindex"', $account);
        $this->assertStringContainsString('suppressTerminalCta', $account);
        $this->assertStringContainsString('suppressTerminalCta', $library);
        $this->assertStringContainsString('lg:justify-start', $account);
        $this->assertStringContainsString('lg:justify-start', $library);
        $this->assertMatchesRegularExpression(
            '/\.reader-surface\s*\{[^}]*border:\s*1px solid[^}]*background:\s*var\(--color-canvas-bright\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.reader-form-control\s*\{[^}]*border:\s*1px solid[^}]*background:\s*var\(--color-canvas\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.reader-form-control:focus-visible\s*\{[^}]*border-color:\s*var\(--color-violet-700\);[^}]*box-shadow:/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            "/\\.reader-form-control\\[aria-invalid='true'\\]\\s*\\{[^}]*border-color:\\s*var\\(--color-danger\\);/s",
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.reader-feedback\s*\{[^}]*border-inline-start:\s*3px solid var\(--color-violet-700\);/s',
            $css,
        );

        $community = $this->readProjectFile('resources/views/livewire/website/article-community.blade.php');

        $this->assertStringContainsString('min-h-11', $community);
        $this->assertStringContainsString('aria-describedby="report-comment-description"', $community);
        $this->assertStringContainsString('wire:key="comment-', $community);
        $this->assertStringContainsString('wire:key="reply-', $community);
        $this->assertStringContainsString("x-init=\"window.addEventListener('scroll'", $community);
        $this->assertStringContainsString('role="dialog"', $community);
        $this->assertStringContainsString('aria-modal="true"', $community);
        $this->assertStringContainsString('wire:key="report-dialog"', $community);
        $this->assertStringContainsString('dir="auto"', $community);
    }

    public function test_article_sharing_is_progressively_enhanced_and_accessible(): void
    {
        $component = $this->readProjectFile('resources/views/components/article-share.blade.php');
        $application = $this->readProjectFile('resources/js/app.js');
        $sharing = $this->readProjectFile('resources/js/article-share.js');
        $css = $this->readProjectFile('resources/css/app.css');

        $this->assertStringContainsString('data-article-native-share', $component);
        $this->assertStringContainsString('data-article-copy-link', $component);
        $this->assertStringContainsString('aria-live="polite"', $component);
        $this->assertSame(3, substr_count($component, 'rel="noopener noreferrer"'));
        $this->assertStringNotContainsString('qabilah.com', $component);
        $this->assertStringNotContainsString('data-article-qabilah-share', $component);
        $this->assertStringContainsString("await import('./article-share')", $application);
        $this->assertStringContainsString("typeof navigator.share === 'function'", $sharing);
        $this->assertStringContainsString('navigator.clipboard?.writeText', $sharing);
        $this->assertStringContainsString("document.execCommand('copy')", $sharing);
        $this->assertStringNotContainsString('qabilahLink', $sharing);
        $this->assertStringContainsString('}, 2000);', $sharing);
        $this->assertStringContainsString('data-article-copy-success', $component);
        $this->assertStringContainsString('data-default-label=', $component);
        $this->assertStringNotContainsString('window.location.href', $sharing);
        $this->assertMatchesRegularExpression(
            '/\.article-share__action\s*\{[^}]*min-height:\s*2\.75rem;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.article-share\s*\{[^}]*grid-template-columns:\s*auto minmax\(0, 1fr\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 39\.999rem\)\s*\{\s*\.article-share\s*\{[^}]*grid-template-columns:\s*minmax\(0, 1fr\);[^}]*align-items:\s*start;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 39\.999rem\)\s*\{.*?\.article-share__actions\s*\{[^}]*grid-template-columns:\s*repeat\(2, minmax\(0, 1fr\)\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(max-width: 39\.999rem\)\s*\{.*?\.article-share__action--primary\s*\{[^}]*grid-column:\s*1 \/ -1;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.article-share-rail\s*\{[^}]*border-block:\s*1px solid/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.reader-panel__primary\s*\{[^}]*padding-block:\s*0;[^}]*\}/s',
            $css,
        );
        $this->assertDoesNotMatchRegularExpression(
            '/\.reader-panel__primary\s*\{[^}]*border-block:/s',
            $css,
        );
    }

    public function test_public_controls_follow_the_corner_radius_contract(): void
    {
        $css = $this->readProjectFile('resources/css/app.css');
        $navbar = $this->readProjectFile('resources/views/components/partials/navbar.blade.php');
        $decisionRoom = $this->readProjectFile('resources/views/livewire/website/decision-room.blade.php');
        $readerAccount = $this->readProjectFile('resources/views/website/reader-account.blade.php');

        $this->assertStringContainsString('--control-radius: 0.25rem;', $css);

        foreach ([
            '.skip-link',
            '.menu-toggle',
            '.article-share__action',
            '.reader-mode-toggle',
            '.article-audio__toggle',
            '.back-to-top',
        ] as $selector) {
            $this->assertMatchesRegularExpression(
                '/'.preg_quote($selector, '/').'\s*\{[^}]*border-radius:\s*var\(--control-radius\);/s',
                $css,
                "{$selector} must use the canonical control radius.",
            );
        }

        $this->assertDoesNotMatchRegularExpression(
            '/\.site-nav__account-trigger\s*\{[^}]*border-radius:/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.language-switch\s*\{[^}]*overflow:\s*hidden;[^}]*border-start-start-radius:\s*var\(--control-radius\);[^}]*border-end-start-radius:\s*var\(--control-radius\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.site-nav__utility-rail > \.site-nav__account-trigger\s*\{[^}]*border-start-end-radius:\s*var\(--control-radius\);[^}]*border-end-end-radius:\s*var\(--control-radius\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.site-nav__account > \.site-nav__account-trigger\s*\{[^}]*border-start-end-radius:\s*var\(--control-radius\);[^}]*border-end-end-radius:\s*var\(--control-radius\);/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\[data-magnetic\] > svg\s*\{[^}]*translate:\s*var\(--magnetic-icon-x\) var\(--magnetic-icon-y\);/s',
            $css,
        );
        $this->assertDoesNotMatchRegularExpression('/html\[dir=.ltr.\] \.menu-toggle|html\[dir=.rtl.\] \.menu-toggle/', $css);
        $this->assertMatchesRegularExpression(
            '/\.menu-toggle:focus-visible\s*\{[^}]*box-shadow:\s*0 0 0 3px/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.menu-toggle\s*\{[^}]*transition:\s*none;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.menu-toggle:hover\s*\{[^}]*background:\s*var\(--color-violet-100\);[^}]*color:\s*var\(--color-violet-800\);/s',
            $css,
        );
        $this->assertDoesNotMatchRegularExpression(
            '/\.language-switch__action\s*\{[^}]*border-radius:/s',
            $css,
        );
        $this->assertStringNotContainsString("url('/fonts/noto-sans/", $css);
        $this->assertStringContainsString("url('../fonts/noto-sans/NotoSans-700-latin.woff2')", $css);
        $this->assertFileExists(resource_path('fonts/noto-sans/NotoSans-700-latin.woff2'));
        $this->assertFileExists(resource_path('fonts/noto-sans/NotoSans-800-latin.woff2'));
        $this->assertMatchesRegularExpression(
            '/\.footer-contact__email strong\s*\{[^}]*direction:\s*ltr;[^}]*justify-self:\s*start;[^}]*max-width:\s*100%;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/\.featured-essay figure\s*\{[^}]*aspect-ratio:\s*16\s*\/\s*9;[^}]*overflow:\s*hidden;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 48rem\)\s*\{\s*\.featured-essay\s*\{[^}]*grid-template-columns:\s*minmax\(0, 1fr\);[^}]*align-self:\s*start;/s',
            $css,
        );
        $this->assertMatchesRegularExpression(
            '/@media \(min-width: 72rem\)\s*\{\s*\.publication-intro__grid\s*\{[^}]*align-items:\s*start;[^}]*\}\s*\.publication-intro__copy\s*\{[^}]*padding-block-start:\s*clamp\(7rem, 12vw, 10rem\);/s',
            $css,
        );

        $this->assertMatchesRegularExpression(
            '/\.publication-row__kind\s*\{[^}]*border-radius:\s*999px;/s',
            $css,
        );
        foreach ([$navbar, $decisionRoom, $readerAccount] as $markup) {
            $this->assertStringContainsString('rounded-[var(--control-radius)]', $markup);
            $this->assertStringNotContainsString('rounded-[0.2rem]', $markup);
            $this->assertStringNotContainsString('rounded-[0.3rem]', $markup);
        }

        $this->assertStringContainsString('rounded-full', $decisionRoom);
    }

    public function test_scroll_work_is_frame_throttled_and_reveals_use_the_observer_after_the_initial_pass(): void
    {
        $javascript = $this->readProjectFile('resources/js/app.js');

        $this->assertStringContainsString('const initializeScrollProgress = (signal)', $javascript);
        $this->assertStringContainsString('scrollProgressFrame = window.requestAnimationFrame', $javascript);
        $this->assertStringContainsString("window.addEventListener('scroll', queueScrollProgress", $javascript);
        $this->assertStringContainsString("window.addEventListener('resize', queueScrollProgress", $javascript);
        $this->assertStringContainsString('window.cancelAnimationFrame(scrollProgressFrame)', $javascript);
        $this->assertStringNotContainsString("window.addEventListener('scroll', updateScrollProgress", $javascript);
        $this->assertStringContainsString('revealObserver.observe(element)', $javascript);
        $this->assertStringContainsString(
            'initialRevealFrame = window.requestAnimationFrame(revealVisibleElements)',
            $javascript,
        );
        $this->assertStringNotContainsString("window.addEventListener('scroll', queueVisibleReveal", $javascript);
        $this->assertStringNotContainsString("window.addEventListener('resize', queueVisibleReveal", $javascript);
    }

    private function readProjectFile(string $path): string
    {
        $contents = file_get_contents(base_path($path));

        $this->assertNotFalse($contents, "Unable to read {$path}.");

        return $contents;
    }
}
