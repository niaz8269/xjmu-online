<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** /xjmu-facts-and-sources and /llms.txt: the sourced fact sheet for readers and AI tools. */
class FactsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_facts_page_has_one_h1_sources_and_valid_schema(): void
    {
        $html = $this->get('/xjmu-facts-and-sources')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertSame(1, substr_count($html, 'rel="canonical"'));
        $this->assertLessThanOrEqual(70, mb_strlen(config('xjmu_facts.title')));
        $this->assertLessThanOrEqual(170, mb_strlen(config('xjmu_facts.description')));
        $words = str_word_count($this->wordsOf(config('xjmu_facts.answer')));
        $this->assertGreaterThanOrEqual(40, $words);
        $this->assertLessThanOrEqual(70, $words);
        foreach (['moe.gov.cn', 'wdoms.org', 'ecfmg.org', 'pmdc.pk', 'nmc.org.in'] as $site) {
            $this->assertStringContainsString($site, $html);
        }
        $this->assertStringContainsString('Stated by XJMU', $html);
        $this->assertStringNotContainsString('@@context', $html);
        $this->assertStringNotContainsString('{{', $html);

        preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $html, $m);
        $this->assertGreaterThanOrEqual(3, count($m[1]));
        $this->assertSame(1, substr_count($html, '"@type": "FAQPage"'));
        foreach ($m[1] as $json) {
            $this->assertNotNull(json_decode($json, true), 'JSON-LD must be valid: ' . $json);
        }
    }

    public function test_every_fact_has_a_known_status_and_never_claims_council_recognition_as_official(): void
    {
        foreach (config('xjmu_facts.facts') as [$topic, $text, $status, $url]) {
            $this->assertArrayHasKey($status, config('xjmu_facts.status_labels'), $topic);
            $this->assertStringStartsWith('https://', $url);
        }
        foreach (config('xjmu_facts.facts') as [$topic, $text, $status]) {
            if (in_array($topic, ['Pakistan (PMDC)', 'India (NMC)'], true)) {
                $this->assertSame('stated', $status);
                $this->assertStringContainsString('states that it is recognised', $text);
            }
        }
    }

    public function test_llms_txt_is_plain_text_and_lists_the_facts_page_and_every_guide(): void
    {
        $res = $this->get('/llms.txt')->assertOk();
        $this->assertStringStartsWith('text/plain', (string) $res->headers->get('Content-Type'));
        $body = $res->getContent();
        $this->assertStringStartsWith('# Xinjiang Medical University', $body);
        $this->assertStringContainsString('https://xjmu.online/xjmu-facts-and-sources', $body);
        foreach (array_keys(config('seo_guides')) as $slug) {
            $this->assertStringContainsString('https://xjmu.online/' . $slug, $body);
        }
    }

    public function test_sitemap_lists_the_facts_page(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee('https://xjmu.online/xjmu-facts-and-sources', false);
    }

    private function wordsOf(string $s): string
    {
        return preg_replace('/[^A-Za-z0-9 ]+/', ' ', $s);
    }

    public function test_home_preloads_its_hero_image_and_google_fonts_do_not_block_rendering(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('~<link rel="preload" as="image" href="[^"]*images/campus3\.webp" fetchpriority="high">~', $html);
        $this->assertStringContainsString("media=\"print\" onload=\"this.media='all'", $html);
        // every Google Fonts stylesheet outside <noscript> loads as print first, so it cannot block rendering
        $withoutNoscript = preg_replace('~<noscript>.*?</noscript>~s', '', $html);
        preg_match_all('~<link[^>]*fonts\.googleapis\.com/css2[^>]*>~', $withoutNoscript, $fonts);
        $this->assertNotEmpty($fonts[0]);
        foreach ($fonts[0] as $tag) {
            $this->assertStringContainsString('media="print"', $tag);
        }
        // other pages are not given a preload
        $this->assertStringNotContainsString('rel="preload" as="image"', $this->get('/fees')->getContent());
    }
}
