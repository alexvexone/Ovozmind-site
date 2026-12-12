<?php

namespace Tests\Feature;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Telegram\Bot\HttpClients\GuzzleHttpClient;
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

    public function test_contact_form_stays_available_when_telegram_is_unconfigured(): void
    {
        $requests = [];
        $this->fakeTelegram($requests, new Response(200, body: '{"ok":true,"result":{"message_id":200}}'));
        config(['services.telegram.bot_token' => null]);

        $this->get('/ru')->assertOk()
            ->assertSee('action="/ru/contact"', false)
            ->assertSee('name="_token"', false);
        $this->postJson('/ru/contact', [
            'name' => 'Example',
            'company' => 'Example Co',
            'email' => 'example@example.com',
            'consent' => '1',
        ])->assertServiceUnavailable()
            ->assertJsonPath('message', 'Не удалось отправить заявку. Попробуйте ещё раз.');
        $this->assertSame([], $requests);
    }

    public function test_contact_form_sends_plain_text_to_the_configured_telegram_topic(): void
    {
        $requests = [];
        $this->fakeTelegram($requests, new Response(200, body: '{"ok":true,"result":{"message_id":200}}'));

        $this->followingRedirects()->post('/en/contact', [
            'name' => 'Example <Name>',
            'company' => 'Example Co',
            'phone' => '(99) 123‑45‑67',
            'scenario' => 'Support',
            'message' => '_Text_ & details',
            'utm_source' => 'newsletter',
            'utm_campaign' => 'demo',
            'consent' => '1',
        ])->assertOk()->assertSeeText('Your inquiry was sent.');

        $this->assertCount(1, $requests);
        $request = $requests[0]['request'];
        $this->assertSame('/bot123456:sample_bot_token/sendMessage', $request->getUri()->getPath());
        parse_str((string) $request->getBody(), $payload);
        $this->assertSame('-1001234567890', $payload['chat_id']);
        $this->assertSame('42', $payload['message_thread_id']);
        $this->assertArrayNotHasKey('parse_mode', $payload);
        $this->assertSame("Заявка с сайта /en\nИмя: Example <Name>\nКомпания: Example Co\nТел.: +998991234567\nСценарий: Support\nUTM: newsletter / — / demo\n\n_Text_ & details", $payload['text']);
    }

    #[DataProvider('contactPhoneFormats')]
    public function test_contact_form_validates_phone_numbers(string $phone, ?string $normalized): void
    {
        $requests = [];
        $this->fakeTelegram($requests, new Response(200, body: '{"ok":true,"result":{"message_id":200}}'));

        $response = $this->postJson('/ru/contact', [
            'name' => 'Example',
            'company' => 'Example Co',
            'phone' => $phone,
            'consent' => '1',
        ]);

        if ($normalized === null) {
            $response->assertUnprocessable()->assertJsonValidationErrors('phone');
            $this->assertSame([], $requests);

            return;
        }

        $response->assertOk()->assertJsonPath('message', 'Заявка отправлена. Мы свяжемся с вами.');
        $this->assertCount(1, $requests);
        parse_str((string) $requests[0]['request']->getBody(), $payload);
        $this->assertStringContainsString('Тел.: '.$normalized, $payload['text']);
    }

    public static function contactPhoneFormats(): array
    {
        return [
            'Uzbek international' => ['998 99 123 45 67', '+998991234567'],
            'international dialling prefix' => ['00 44 20 7946 0958', '+442079460958'],
            'international with parentheses' => ['+1 (202) 555-0123', '+12025550123'],
            'incomplete Uzbek number' => ['+998 99 123 45', null],
            'too many digits' => ['+1234567890123456', null],
            'letters' => ['+998 99 123 45 AB', null],
            'unbalanced parentheses' => ['+998 (99 123 45 67', null],
        ];
    }

    public function test_contact_form_shows_field_errors_and_keeps_safe_input(): void
    {
        $this->followingRedirects()->post('/ru/contact', [
            'name' => 'Example',
            'company' => ['invalid'],
            'phone' => '+998 12',
        ])->assertOk()
            ->assertSee('aria-describedby="contact-hint contact-error-phone"', false)
            ->assertSee('id="contact-error-consent"', false)
            ->assertSee('value="Example"', false)
            ->assertSee('value="+998 12"', false)
            ->assertSeeText('Введите номер с кодом страны, например +998 99 123 45 67.');
    }

    public function test_contact_form_preserves_input_when_telegram_rejects_the_message(): void
    {
        $requests = [];
        $this->fakeTelegram($requests, new Response(400, body: '{"ok":false,"error_code":400,"description":"Bad Request: message thread not found"}'));

        $this->post('/ru/contact', [
            'name' => 'Example',
            'company' => 'Example Co',
            'email' => 'example@example.com',
            'consent' => '1',
        ])->assertStatus(303)
            ->assertRedirect('/ru#contact')
            ->assertSessionHasErrors('delivery')
            ->assertSessionHasInput('email', 'example@example.com')
            ->assertSessionMissing('contact_sent');
        $this->assertCount(1, $requests);
    }

    private function configureTelegram(): void
    {
        config(['services.telegram' => [
            'bot_token' => '123456:sample_bot_token',
            'chat_id' => '-1001234567890',
            'message_thread_id' => '42',
        ]]);
    }

    private function fakeTelegram(array &$requests, Response $response): void
    {
        $this->configureTelegram();
        $handler = HandlerStack::create(new MockHandler([$response]));
        $handler->push(Middleware::history($requests));
        $this->app->instance(GuzzleHttpClient::class, new GuzzleHttpClient(new Client(['handler' => $handler])));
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
