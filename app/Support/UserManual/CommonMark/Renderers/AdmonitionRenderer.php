<?php

namespace App\Support\UserManual\CommonMark\Renderers;

use App\Support\UserManual\CommonMark\Blocks\AdmonitionBlock;
use App\Support\UserManual\UserManualIcon;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\HtmlElement;
use League\CommonMark\Util\Xml;

class AdmonitionRenderer implements NodeRendererInterface
{
    public function render(Node $node, ChildNodeRendererInterface $childRenderer)
    {
        if (! $node instanceof AdmonitionBlock) {
            throw new \InvalidArgumentException('Incompatible node type: '.get_class($node));
        }

        $kind = $node->kind;
        $allowed = ['info', 'warning', 'tip', 'danger'];
        $kind = in_array($kind, $allowed, true) ? $kind : 'info';
        $labels = ['info' => 'Nota', 'warning' => 'Importante', 'tip' => 'Consejo', 'danger' => 'Cuidado'];
        $icons = ['info' => 'info', 'warning' => 'alert-triangle', 'tip' => 'lightbulb', 'danger' => 'shield-alert'];

        $inner = (string) $childRenderer->renderNodes($node->children());

        // Note: inner HTML is produced by CommonMark renderer (already escaped per config).
        return new HtmlElement(
            'div',
            ['class' => 'um-admonition um-admonition--'.Xml::escape($kind)],
            '<div class="um-admonition__icon" aria-hidden="true">'.UserManualIcon::render($icons[$kind], 'um-icon').'</div>'
            .'<div class="um-admonition__body"><div class="um-admonition__label">'.$labels[$kind].'</div>'.$inner.'</div>'
        );
    }
}
