<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class MarketingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
    }

    public function test_all_language_routes_render_russian_drafts_with_correct_links(): void
    {
        foreach (['ru', 'uz', 'en'] as $locale) {
            foreach (['' => 'landing', '/privacy' => 'privacy', '/terms' => 'terms'] as $suffix => $name) {
                $response = $this->get('/'.$locale.$suffix)->assertOk();
                $response->assertSee('lang="ru"', false)->assertSee('data-locale="'.$locale.'"', false);
                foreach (['ru', 'uz', 'en'] as $other) {
                    $response->assertSee(route($name, ['locale' => $other]), false);
                }
                $this->assertSame(1, substr_count($response->getContent(), '<h1'));
            }
        }
    }

    public function test_selected_locale_is_preserved_and_explicit_routes_are_not_overridden(): void
    {
        $this->get('/uz/privacy')->assertOk()->assertSessionHas('locale', 'uz');
        $this->get('/')->assertRedirect('/uz');
        $this->withHeader('Accept-Language', 'en')->get('/ru')->assertOk()->assertSessionHas('locale', 'ru');
        $this->get('/de')->assertNotFound();
        $this->get('/ru/missing')->assertNotFound();
    }

    public function test_seo_tags_and_sitemap_respect_draft_languages(): void
    {
        config(['marketing.indexable' => true]);
        $this->get('/ru')->assertSee('<link rel="canonical" href="'.route('landing', ['locale' => 'ru']).'">', false)
            ->assertSee('hreflang="ru"', false)->assertSee('hreflang="x-default"', false)
            ->assertSee('og:title', false)->assertSee('twitter:card', false)
            ->assertSee('name="description"', false)->assertSee('index,follow', false);
        $this->get('/en')->assertSee('noindex,nofollow', false)->assertDontSee('hreflang="en"', false);
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('landing', ['locale' => 'ru']))->assertDontSee('/en')->assertDontSee('/privacy');
        $this->get('/robots.txt')->assertOk()->assertSee('Allow: /')->assertSee('Sitemap:');
        config(['marketing.indexable' => false]);
        $this->get('/robots.txt')->assertSee('Disallow: /');
    }

    public function test_approved_translations_can_be_enabled_without_route_changes(): void
    {
        config(['marketing.indexable' => true, 'marketing.translated_locales' => ['ru', 'uz', 'en'], 'marketing.legal.privacy_approved' => true, 'marketing.legal.terms_approved' => true]);
        $this->get('/ru')->assertSee('hreflang="uz-Latn"', false)->assertSee('hreflang="en"', false);
        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertSame(9, substr_count($response->getContent(), '<url>'));
    }

    public function test_analytics_is_not_loaded_without_configuration_and_consent(): void
    {
        $this->get('/ru')->assertDontSee('googletagmanager.com')->assertDontSee('class="analytics-consent"', false);
        config(['marketing.analytics.enabled' => true, 'marketing.analytics.ga4_id' => 'G-EXAMPLE']);
        $this->get('/ru')->assertSee('class="analytics-consent"', false)->assertDontSee('<script src="https://www.googletagmanager.com', false);
    }
}
