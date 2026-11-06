<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class MarketingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
    }

    public function test_all_language_routes_render_localized_content_and_language_links(): void
    {
        $locales = [
            'ru' => ['ru', ['качества звонков', 'Политика конфиденциальности', 'Условия использования']],
            'uz' => ['uz-Latn', ['nazorat qilish', 'Maxfiylik siyosati', 'Foydalanish shartlari']],
            'en' => ['en', ['monitoring', 'Privacy Policy', 'Terms of Use']],
        ];

        foreach ($locales as $locale => [$language, $headings]) {
            foreach (['' => 'landing', '/privacy' => 'privacy', '/terms' => 'terms'] as $suffix => $name) {
                $response = $this->get('/'.$locale.$suffix)->assertOk();
                $response->assertSee('lang="'.$language.'"', false)->assertSee('data-locale="'.$locale.'"', false);
                $response->assertSeeText(array_shift($headings));

                foreach (array_keys($locales) as $other) {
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

    public function test_each_landing_has_a_self_canonical_and_reciprocal_alternates(): void
    {
        config(['app.url' => 'https://ovozmind.test', 'marketing.indexable' => true]);

        foreach (['ru' => 'ru_RU', 'uz' => 'uz_UZ', 'en' => 'en_US'] as $locale => $ogLocale) {
            $response = $this->get('http://preview.test/'.$locale.'?utm_source=campaign')->assertOk()
                ->assertSee('<link rel="canonical" href="https://ovozmind.test/'.$locale.'">', false)
                ->assertSee('<meta name="robots" content="index,follow">', false)
                ->assertSee('<meta property="og:locale" content="'.$ogLocale.'">', false)
                ->assertSee('og:title', false)->assertSee('twitter:card', false)
                ->assertSee('name="description"', false);

            foreach (['ru' => 'ru', 'uz-Latn' => 'uz', 'en' => 'en', 'x-default' => 'ru'] as $language => $alternate) {
                $response->assertSee('hreflang="'.$language.'" href="https://ovozmind.test/'.$alternate.'"', false);
            }
        }
    }

    public function test_legal_pages_are_indexable_only_after_approval(): void
    {
        config(['marketing.indexable' => true, 'marketing.legal.privacy_approved' => false, 'marketing.legal.terms_approved' => false]);
        $this->get('/en/privacy')->assertSee('noindex,nofollow', false)->assertDontSee('hreflang=', false);
        $this->get('/uz/terms')->assertSee('noindex,nofollow', false)->assertDontSee('hreflang=', false);

        config(['marketing.legal.privacy_approved' => true]);
        $this->get('/en/privacy')->assertSee('content="index,follow"', false)
            ->assertSee('hreflang="uz-Latn" href="'.config('app.url').'/uz/privacy"', false);
        $this->get('/uz/terms')->assertSee('noindex,nofollow', false);
    }

    public function test_sitemap_command_generates_static_files_for_indexable_pages(): void
    {
        $public = public_path();
        $output = sys_get_temp_dir().'/ovozmind-sitemap-'.Str::uuid();
        File::ensureDirectoryExists($output);
        $this->app->usePublicPath($output);

        try {
            config(['app.url' => 'https://ovozmind.test', 'marketing.indexable' => true, 'marketing.legal.privacy_approved' => false, 'marketing.legal.terms_approved' => false]);
            $this->artisan('sitemap:generate')->assertSuccessful();
            $sitemap = simplexml_load_file($output.'/sitemap.xml');
            $this->assertCount(3, $sitemap->url);
            $this->assertSame([
                'https://ovozmind.test/ru', 'https://ovozmind.test/uz', 'https://ovozmind.test/en',
            ], array_map(fn ($url) => (string) $url->loc, iterator_to_array($sitemap->url, false)));
            foreach ($sitemap->url as $url) {
                $alternates = [];
                foreach ($url->children('http://www.w3.org/1999/xhtml')->link as $link) {
                    $attributes = $link->attributes();
                    $this->assertSame('alternate', (string) $attributes['rel']);
                    $alternates[(string) $attributes['hreflang']] = (string) $attributes['href'];
                }
                $this->assertSame([
                    'ru' => 'https://ovozmind.test/ru',
                    'uz-Latn' => 'https://ovozmind.test/uz',
                    'en' => 'https://ovozmind.test/en',
                    'x-default' => 'https://ovozmind.test/ru',
                ], $alternates);
            }
            $this->assertSame("User-agent: *\nAllow: /\n\nSitemap: https://ovozmind.test/sitemap.xml\n", File::get($output.'/robots.txt'));

            config(['marketing.legal.privacy_approved' => true, 'marketing.legal.terms_approved' => true]);
            $this->artisan('sitemap:generate')->assertSuccessful();
            $sitemap = File::get($output.'/sitemap.xml');
            $this->assertSame(9, substr_count($sitemap, '<url>'));
            $this->assertStringContainsString('hreflang="uz-Latn" href="https://ovozmind.test/uz/privacy"', $sitemap);
            $this->assertStringContainsString('hreflang="x-default" href="https://ovozmind.test/ru/terms"', $sitemap);

            config(['marketing.indexable' => false]);
            $this->artisan('sitemap:generate')->assertSuccessful();
            $this->assertStringNotContainsString('<url>', File::get($output.'/sitemap.xml'));
            $this->assertStringContainsString('Disallow: /', File::get($output.'/robots.txt'));
        } finally {
            $this->app->usePublicPath($public);
            File::deleteDirectory($output);
        }
    }

    public function test_open_graph_is_page_specific_cacheable_and_ignores_query_input(): void
    {
        $landing = $this->get('/og/ru/landing.png')->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeaderMissing('Set-Cookie');
        $this->assertSame([1200, 630], array_slice(getimagesizefromstring($landing->getContent()), 0, 2));

        $etag = $landing->headers->get('ETag');
        $this->assertNotNull($etag);
        $this->get('/og/ru/landing.png?title=untrusted&url=https%3A%2F%2Fexample.test', ['If-None-Match' => $etag])->assertStatus(304);
        $privacy = $this->get('/og/ru/privacy.png')->assertOk();
        $this->assertNotSame($etag, $privacy->headers->get('ETag'));
        $english = $this->get('/og/en/landing.png')->assertOk();
        $this->assertNotSame($etag, $english->headers->get('ETag'));
        $this->get('/og/ru/unknown.png')->assertNotFound();
        $this->get('/og/de/landing.png')->assertNotFound();
        $this->get('/ru/privacy')->assertSee(config('app.url').'/og/ru/privacy.png', false);
    }

    public function test_contact_form_posts_to_a_configured_public_https_crm(): void
    {
        $this->get('/ru')->assertOk()->assertSee('<fieldset disabled>', false);
        config(['marketing.crm_form_url' => 'https://crm.example.test/forms/contact']);
        $this->get('/ru')->assertOk()
            ->assertSee('action="https://crm.example.test/forms/contact"', false)
            ->assertDontSee('<fieldset disabled>', false)
            ->assertDontSee('submission_token')
            ->assertDontSee('name="_token"', false);
        $this->post('/contact-requests')->assertNotFound();

        config(['marketing.crm_form_url' => 'javascript://crm.example.test/submit']);
        $this->get('/ru')->assertSee('<fieldset disabled>', false);
    }

    public function test_analytics_is_not_loaded_without_configuration_and_consent(): void
    {
        config(['marketing.analytics.enabled' => false, 'marketing.analytics.ga4_id' => 'G-EXAMPLE', 'marketing.analytics.gtm_id' => null]);
        $this->get('/ru/privacy')->assertDontSee('googletagmanager.com')->assertDontSee('class="analytics-consent"', false)
            ->assertDontSee('data-reset-analytics', false);

        config(['marketing.analytics.enabled' => true, 'marketing.analytics.ga4_id' => null]);
        $this->get('/ru/privacy')->assertDontSee('class="analytics-consent"', false)->assertDontSee('data-reset-analytics', false);

        config(['marketing.analytics.ga4_id' => 'G-EXAMPLE']);
        $this->get('/ru/privacy')->assertSee('class="analytics-consent"', false)->assertDontSee('data-reset-analytics', false)
            ->assertDontSee('<script src="https://www.googletagmanager.com', false);
    }
}
