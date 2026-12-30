<?php

namespace App\Support\UserManual;

use Illuminate\Support\Str;

final class UserManualContentDecorator
{
    /**
     * @return array{html: string, toc: list<array{id: string, title: string, kind: string}>}
     */
    public function decorate(string $html): array
    {
        $html = $this->decorateCallouts($html);
        $parts = preg_split('/(?=<h2(?:\s[^>]*)?>)/i', $html, -1, PREG_SPLIT_NO_EMPTY) ?: [$html];
        $out = [];
        $toc = [];
        $sectionNumber = 0;

        foreach ($parts as $part) {
            if (preg_match('/^\s*<h2(?:\s[^>]*)?>(.*?)<\/h2>(.*)$/is', $part, $matches) !== 1) {
                $out[] = $part;

                continue;
            }

            $sectionNumber++;
            $headingHtml = $matches[1];
            $body = $matches[2];
            $title = trim(html_entity_decode(strip_tags($headingHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $title = $title !== '' ? $title : 'Sección';
            $kind = $this->kindFor($title, $body);
            $id = 'um-seccion-'.$sectionNumber;
            $icon = UserManualIcon::render($this->iconFor($kind), 'um-icon');

            $heading = '<h2 class="um-section__heading" id="'.e($id).'">'
                .'<span class="um-section__icon" aria-hidden="true">'.$icon.'</span>'
                .'<span class="um-section__title">'.$headingHtml.'</span>'
                .'</h2>';

            $out[] = '<section class="um-section um-section--'.e($kind).'" aria-labelledby="'.e($id).'">'.$heading.$body.'</section>';

            if (! in_array($kind, ['intro', 'related'], true)) {
                $toc[] = ['id' => $id, 'title' => $title, 'kind' => $kind];
            }
        }

        return ['html' => implode("\n", $out), 'toc' => $toc];
    }

    private function decorateCallouts(string $html): string
    {
        $icon = UserManualIcon::render('lightbulb', 'um-icon');

        return preg_replace_callback(
            '#<blockquote>\s*(.*?)\s*</blockquote>#s',
            static fn (array $matches): string => '<aside class="um-callout">'
                .'<span class="um-callout__icon" aria-hidden="true">'.$icon.'</span>'
                .'<div class="um-callout__body">'.$matches[1].'</div>'
                .'</aside>',
            $html,
        ) ?? $html;
    }

    private function kindFor(string $title, string $body): string
    {
        $normalized = strtolower(trim((string) preg_replace('/\s+/', ' ', Str::ascii($title))));

        if (str_starts_with($normalized, 'en esta pantalla') || str_starts_with($normalized, 'si llegaste aqui')) {
            return 'intro';
        }

        if (str_starts_with($normalized, 'segun tu rol')) {
            return 'roles';
        }

        if (str_starts_with($normalized, 'ver tambien')) {
            return 'related';
        }

        if (
            str_starts_with($normalized, 'si no ves')
            || str_starts_with($normalized, 'cuando no puedes')
            || str_starts_with($normalized, 'antes de')
            || str_starts_with($normalized, 'si una herramienta no')
        ) {
            return 'warning';
        }

        if (str_contains($body, '<ol')) {
            return 'steps';
        }

        return 'default';
    }

    private function iconFor(string $kind): string
    {
        return match ($kind) {
            'intro' => 'eye',
            'roles' => 'users',
            'warning' => 'alert-triangle',
            'related' => 'link',
            'steps' => 'list-checks',
            default => 'file-text',
        };
    }
}
