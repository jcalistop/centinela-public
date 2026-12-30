<?php

namespace Tests\Feature;

use App\Support\UserManual\UserManualContentDecorator;
use App\Support\UserManual\UserManualRenderer;
use Tests\TestCase;

class UserManualContentDecoratorTest extends TestCase
{
    public function test_it_wraps_known_sections_with_classes_icons_and_toc(): void
    {
        $html = '<h2>En esta pantalla</h2><p>Introducción de la ayuda.</p>'
            .'<h2>Registrar una evaluación</h2><ol><li>Primer paso.</li></ol>'
            .'<h2>Según tu rol</h2><ul><li><strong>Visualizador:</strong> consulta.</li></ul>'
            .'<h2>Ver también</h2><ul><li><a href="/admin/user-manual">Índice</a></li></ul>';

        $result = (new UserManualContentDecorator)->decorate($html);

        $this->assertStringContainsString('um-section um-section--intro', $result['html']);
        $this->assertStringContainsString('um-section um-section--steps', $result['html']);
        $this->assertStringContainsString('um-section um-section--roles', $result['html']);
        $this->assertStringContainsString('um-section um-section--related', $result['html']);
        $this->assertStringContainsString('aria-labelledby="um-seccion-2"', $result['html']);
        $this->assertStringContainsString('um-section__icon', $result['html']);
        $this->assertSame('um-seccion-2', $result['toc'][0]['id']);
        $this->assertSame('Registrar una evaluación', $result['toc'][0]['title']);
        $this->assertCount(2, $result['toc']);
    }

    public function test_it_uses_a_generic_section_for_unknown_headings(): void
    {
        $result = (new UserManualContentDecorator)->decorate('<h2>Una sección sin tipo</h2><p>Texto.</p>');

        $this->assertStringContainsString('um-section um-section--default', $result['html']);
        $this->assertStringContainsString('um-icon', $result['html']);
        $this->assertCount(1, $result['toc']);
    }

    public function test_it_turns_blockquotes_into_callouts_with_an_icon(): void
    {
        $result = (new UserManualContentDecorator)->decorate(
            '<h2>Antes de cambiar</h2><blockquote><p><strong>Cuidado.</strong> Revisa el efecto.</p></blockquote>',
        );

        $this->assertStringContainsString('class="um-callout"', $result['html']);
        $this->assertStringContainsString('Revisa el efecto.', $result['html']);
        $this->assertStringNotContainsString('<blockquote>', $result['html']);
    }

    public function test_the_renderer_returns_decorated_html_and_toc(): void
    {
        $result = (new UserManualRenderer)->render("## En esta pantalla\n\nIntro.\n\n## Consultar\n\n1. Paso.\n");

        $this->assertStringContainsString('um-section--intro', $result['html']);
        $this->assertStringContainsString('um-section--steps', $result['html']);
        $this->assertSame('Consultar', $result['toc'][0]['title']);
    }
}
