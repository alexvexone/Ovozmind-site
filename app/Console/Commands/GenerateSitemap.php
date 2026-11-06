<?php

namespace App\Console\Commands;

use App\Support\MarketingSeo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate sitemap.xml and robots.txt for the configured site';

    public function handle(): int
    {
        $indexable = config('marketing.indexable');
        $sitemap = Sitemap::create();

        foreach (array_keys(config('marketing.pages')) as $page) {
            $locales = MarketingSeo::indexableLocales($page);
            $alternates = MarketingSeo::alternateUrls($page, $locales);

            foreach ($locales as $locale) {
                $url = Url::create($alternates[MarketingSeo::languageTag($locale)]);

                foreach ($alternates as $language => $href) {
                    $url->addAlternate($href, $language);
                }

                $sitemap->add($url);
            }
        }

        File::replace(public_path('sitemap.xml'), $sitemap->render(), 0644);
        $rule = $indexable ? 'Allow: /' : 'Disallow: /';
        $sitemapUrl = rtrim(config('app.url'), '/').'/sitemap.xml';
        File::replace(public_path('robots.txt'), "User-agent: *\n{$rule}\n\nSitemap: {$sitemapUrl}\n", 0644);

        $this->info('Generated public/sitemap.xml and public/robots.txt.');

        return self::SUCCESS;
    }
}
