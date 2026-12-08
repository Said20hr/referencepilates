<?php

namespace App\Support;

class SiteEditor
{
    /** Tags an admin may keep in edited text. */
    private const ALLOWED = '<br><em><strong><b><i><u><a><span>';

    public static function canEdit(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    /** Keep simple formatting only: no scripts, no event handlers, no javascript: links. */
    public static function clean(string $html): string
    {
        $html = str_replace(["\u{00a0}", '&nbsp;'], [' ', ' '], $html);
        $html = preg_replace('#<div[^>]*>#i', '<br>', $html);
        $html = strip_tags($html, self::ALLOWED);
        // Drop every attribute except href on links and class on em/span.
        $html = preg_replace_callback('#<(a|em|span|strong|b|i|u|br)(\s[^>]*)?>#i', function ($m) {
            $tag = strtolower($m[1]);
            $attrs = $m[2] ?? '';
            $keep = '';
            if ($tag === 'a' && preg_match('#href\s*=\s*"([^"]*)"#i', $attrs, $h)) {
                $href = trim(html_entity_decode($h[1]));
                if (preg_match('#^(https?:|mailto:|tel:|/|\#)#i', $href)) {
                    $keep = ' href="'.e($href).'"';
                }
            } elseif (in_array($tag, ['em', 'span'], true) && preg_match('#class\s*=\s*"([a-zA-Z0-9_\- ]*)"#', $attrs, $c)) {
                $keep = ' class="'.$c[1].'"';
            }

            return '<'.$tag.$keep.'>';
        }, $html);
        $html = preg_replace('#(<br>\s*){3,}#i', '<br><br>', $html);

        return trim(preg_replace('#^(<br>\s*)+|(<br>\s*)+$#i', '', $html));
    }
}
