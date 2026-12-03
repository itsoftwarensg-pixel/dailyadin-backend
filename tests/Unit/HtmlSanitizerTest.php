<?php

namespace Tests\Unit;

use App\Services\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_it_preserves_bengali_text(): void
    {
        $html = (new HtmlSanitizer())->sanitize('<p>বাংলাদেশের সংবাদ</p>');
        $this->assertStringContainsString('বাংলাদেশের সংবাদ', html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    public function test_it_removes_script_svg_event_handlers_and_javascript_urls(): void
    {
        $html = (new HtmlSanitizer())->sanitize('<p onclick="alert(1)">News</p><script>alert(1)</script><svg onload="alert(1)"></svg><a href="javascript:alert(1)">bad</a><img src="javascript:alert(1)">');

        $this->assertStringContainsString('<p>News</p>', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<svg', $html);
        $this->assertStringNotContainsString('onclick=', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }

    public function test_it_keeps_safe_editorial_links_and_hardens_new_tabs(): void
    {
        $html = (new HtmlSanitizer())->sanitize('<a href="https://dailyadin.com" target="_blank">Read</a>');

        $this->assertStringContainsString('href="https://dailyadin.com"', $html);
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_it_preserves_editor_colors_without_executable_css(): void
    {
        $html = (new HtmlSanitizer())->sanitize('<p><span style="color: #ff0000; background-color: rgb(255, 255, 0); background-image: url(javascript:alert(1)); position: fixed">রঙিন সংবাদ</span></p>');
        $this->assertStringContainsString('color: #ff0000', $html);
        $this->assertStringContainsString('background-color: rgb(255, 255, 0)', $html);
        $this->assertStringNotContainsString('background-image', $html);
        $this->assertStringNotContainsString('position:', $html);
    }
}
