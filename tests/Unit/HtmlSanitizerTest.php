<?php

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_removes_script_tags(): void
    {
        $out = HtmlSanitizer::sanitize('<p>Hello</p><script>alert(1)</script>');
        $this->assertStringContainsString('<p>Hello</p>', $out);
        $this->assertStringNotContainsString('<script', strtolower($out));
        $this->assertStringNotContainsString('alert(1)', $out);
    }

    public function test_it_removes_event_handlers_and_dangerous_img_attrs(): void
    {
        $out = HtmlSanitizer::sanitize('<p>Hi</p><img src=x onerror=alert(1)>');
        $this->assertStringNotContainsString('onerror', strtolower($out));
        $this->assertStringNotContainsString('alert', strtolower($out));
        $this->assertStringNotContainsString('src="x"', $out);
    }

    public function test_it_removes_svg_onload(): void
    {
        $out = HtmlSanitizer::sanitize('<svg onload=alert(1)><circle r=10></circle></svg>');
        $this->assertStringNotContainsString('svg', strtolower($out));
        $this->assertStringNotContainsString('onload', strtolower($out));
        $this->assertStringNotContainsString('alert', strtolower($out));
    }

    public function test_it_blocks_javascript_urls(): void
    {
        $out = HtmlSanitizer::sanitize('<a href="javascript:alert(1)">klik</a>');
        $this->assertStringNotContainsString('javascript:', strtolower($out));
        $this->assertStringContainsString('klik', $out);
    }

    public function test_it_blocks_data_urls_and_event_handlers(): void
    {
        $out = HtmlSanitizer::sanitize('<a href="data:text/html;base64,PHNjcmlwdD4=" onclick="alert(1)">x</a>');
        $this->assertStringNotContainsString('data:', strtolower($out));
        $this->assertStringNotContainsString('onclick', strtolower($out));
        $this->assertStringContainsString('x', $out);
    }

    public function test_it_preserves_safe_article_html(): void
    {
        $html = '<h2>Judul</h2><p>Teks <strong>tebal</strong> dan <em>miring</em>.</p><ul><li>Satu</li></ul><blockquote>Kutip</blockquote><p><a href="https://lantang.test/artikel" target="_blank" rel="nofollow">link</a></p>';
        $out = HtmlSanitizer::sanitize($html);
        $this->assertStringContainsString('<h2>Judul</h2>', $out);
        $this->assertStringContainsString('<strong>tebal</strong>', $out);
        $this->assertStringContainsString('<em>miring</em>', $out);
        $this->assertStringContainsString('<li>Satu</li>', $out);
        $this->assertStringContainsString('<blockquote>Kutip</blockquote>', $out);
        $this->assertStringContainsString('href="https://lantang.test/artikel"', $out);
        $this->assertStringContainsString('noopener', $out);
    }

    public function test_it_converts_plain_text_to_paragraphs(): void
    {
        $out = HtmlSanitizer::sanitize("Paragraf satu.\n\nParagraf dua.");
        $this->assertStringContainsString('<p>Paragraf satu.</p>', $out);
        $this->assertStringContainsString('<p>Paragraf dua.</p>', $out);
    }

    public function test_it_removes_iframe_and_keeps_safe_content(): void
    {
        $out = HtmlSanitizer::sanitize('<iframe src="https://evil.test"></iframe><p>aman</p>');
        $this->assertStringNotContainsString('<iframe', strtolower($out));
        $this->assertStringContainsString('<p>aman</p>', $out);
    }
}
