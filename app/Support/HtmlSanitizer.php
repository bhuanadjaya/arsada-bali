<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer as SymfonySanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerAction;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Allowlist-based HTML sanitizer.
 *
 * - scraped(): HTML from hospital websites (ingest API). Strict allowlist from CLAUDE.md.
 * - editor():  HTML written by admins in the rich text editor (Trix), which also emits div/h1/pre/del.
 *
 * Unknown wrapper elements are removed but their text is kept; dangerous elements
 * (script, style, iframe, ...) are removed together with their content.
 */
class HtmlSanitizer
{
    /** Elements removed together with their children. */
    private const DROPPED = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet',
        'noscript', 'template', 'form', 'input', 'button', 'select', 'textarea',
        'svg', 'math', 'link', 'meta', 'base', 'head', 'title',
    ];

    private static ?SymfonySanitizer $scraped = null;

    private static ?SymfonySanitizer $editor = null;

    public static function scraped(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        self::$scraped ??= new SymfonySanitizer(self::baseConfig());

        return trim(self::$scraped->sanitize($html));
    }

    public static function editor(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        self::$editor ??= new SymfonySanitizer(self::baseConfig()
            ->allowElement('div')
            ->allowElement('h1')
            ->allowElement('pre')
            ->allowElement('del'));

        return trim(self::$editor->sanitize($html));
    }

    private static function baseConfig(): HtmlSanitizerConfig
    {
        $config = (new HtmlSanitizerConfig)
            ->defaultAction(HtmlSanitizerAction::Block)
            ->allowElement('p')
            ->allowElement('br')
            ->allowElement('strong')
            ->allowElement('em')
            ->allowElement('ul')
            ->allowElement('ol')
            ->allowElement('li')
            ->allowElement('a', ['href'])
            ->allowElement('h2')
            ->allowElement('h3')
            ->allowElement('h4')
            ->allowElement('blockquote')
            ->allowElement('img', ['src', 'alt'])
            ->allowLinkSchemes(['http', 'https', 'mailto'])
            ->allowMediaSchemes(['http', 'https'])
            ->allowRelativeLinks(false)
            ->allowRelativeMedias(false)
            ->forceAttribute('a', 'rel', 'noopener noreferrer nofollow')
            ->withMaxInputLength(1_000_000);

        foreach (self::DROPPED as $element) {
            $config = $config->dropElement($element);
        }

        return $config;
    }
}
