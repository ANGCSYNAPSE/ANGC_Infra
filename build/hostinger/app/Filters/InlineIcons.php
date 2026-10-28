<?php

namespace App\Filters;

use App\Libraries\FeatherIcons;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Turns <i data-feather="name"></i> placeholders into real inline SVG on the server.
 *
 * The theme normally does this in the browser (feather.replace()), only after the page's
 * scripts have loaded. Until then every icon is an empty box, so while moving between
 * sections the new page briefly appeared with its sidebar and header icons missing.
 * Rendering them here means the very first paint already has them. Pages still call
 * feather.replace(); it simply finds nothing left to replace.
 */
class InlineIcons implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        if (strpos($response->getHeaderLine('Content-Type'), 'text/html') === false) {
            return null;
        }
        $body = $response->getBody();
        if (! is_string($body)) {
            return null;
        }

        // End-of-page marker for <link rel="expect" href="#ang-page-end" blocking="render">
        // (see layouts/_favicon.php): the browser waits for it before its first paint.
        if (strpos($body, 'href="#ang-page-end"') !== false && strpos($body, 'id="ang-page-end"') === false) {
            $end = strripos($body, '</body>');
            if ($end !== false) {
                $body = substr($body, 0, $end) . '<i id="ang-page-end" hidden></i>' . substr($body, $end);
                $response->setBody($body);
            }
        }

        if (strpos($body, 'data-feather') === false) {
            return null;
        }

        $out = preg_replace_callback(
            '~<i\b([^>]*?)\bdata-feather="([a-z0-9-]+)"([^>]*)>\s*</i>~i',
            static function (array $m): string {
                $inner = FeatherIcons::ICONS[$m[2]] ?? null;
                if ($inner === null) {
                    return $m[0];   // unknown icon name: leave it for feather.replace()
                }

                // carry over the original attributes (class, style, width, height, ...)
                $attrs = [];
                if (preg_match_all('~([a-zA-Z_:][\w:.-]*)="([^"]*)"~', $m[1] . ' ' . $m[3], $a, PREG_SET_ORDER)) {
                    foreach ($a as $p) {
                        $attrs[strtolower($p[1])] = $p[2];
                    }
                }
                $class = trim('feather feather-' . $m[2] . ' ' . ($attrs['class'] ?? ''));
                unset($attrs['class'], $attrs['data-feather']);

                $extra = '';
                foreach ($attrs as $k => $v) {
                    $extra .= ' ' . $k . '="' . $v . '"';
                }
                $size = (isset($attrs['width']) || isset($attrs['height'])) ? '' : ' width="24" height="24"';

                return '<svg xmlns="http://www.w3.org/2000/svg"' . $size . $extra
                    . ' viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"'
                    . ' stroke-linecap="round" stroke-linejoin="round" class="' . $class . '">' . $inner . '</svg>';
            },
            $body
        );

        if (is_string($out) && $out !== $body) {
            $response->setBody($out);
        }

        return null;
    }
}
