<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_only_public_pages_that_can_be_opened_by_guests(): void
    {
        $this->withoutVite();
        $response = $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);
        $xml->registerXPathNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $urls = array_map('strval', $xml->xpath('/sm:urlset/sm:url/sm:loc'));
        $this->assertEqualsCanonicalizing([
            url('/'), url('/products'), url('/bundles'), url('/reviews'),
        ], $urls);

        $page = $this->get('/sitemap')->assertOk()->assertViewIs('storefront.sitemap')->assertSee('Peta situs');
        foreach ($urls as $url) {
            $page->assertSee('href="'.$url.'"', false);
            $this->get($url)->assertOk();
        }
    }
}
