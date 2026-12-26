<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * A form PHP could not take in full is refused with the reason, before the CSRF check.
 *
 * Over post_max_size, PHP drops every field (the CSRF token too), so the visitor only saw "The action you
 * requested is not allowed". Over max_input_vars, PHP silently drops the fields past the limit and the save would
 * go through with part of the form missing. Either way nothing is saved and the person is told what to change.
 */
class PostLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtoupper($request->getMethod()) !== 'POST') {
            return null;
        }
        $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        $limit  = self::bytes((string) ini_get('post_max_size'));
        $fields = (int) ini_get('max_input_vars');

        $msg = null;
        if ($limit > 0 && $length > $limit) {
            $msg = 'The form was too large to save (' . round($length / 1048576, 1) . ' MB; the limit is ' . round($limit / 1048576, 1)
                 . ' MB). Remove some of the chosen images or files, or upload them in a second save.';
        } elseif ($fields > 0 && self::countFields($_POST) >= $fields) {
            $msg = 'The form has more fields than the server accepts in one save (' . $fields . '), so nothing was saved. '
                 . 'Save it in parts (for example fewer new rows at a time), or ask for the server limit max_input_vars to be raised.';
        }
        if ($msg === null) {
            return null;
        }
        log_message('error', 'PostLimitFilter: ' . $msg . ' path=/' . trim($request->getUri()->getPath(), '/'));

        // No session here: PHP has already printed its own warning for such a post, so a flash message cannot be set.
        if ($request->isAJAX()) {
            return service('response')->setStatusCode(413)->setJSON(['success' => false, 'message' => $msg]);
        }

        return service('response')->setStatusCode(413)->setBody(
            '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Not saved</title>'
            . '<div style="font-family:system-ui,sans-serif;max-width:560px;margin:12vh auto;padding:28px;border:1px solid #fecaca;border-radius:16px;background:#fff">'
            . '<h2 style="margin:0 0 8px;color:#b91c1c;font-size:1.25rem">Nothing was saved</h2><p style="color:#374151;line-height:1.55">' . esc($msg) . '</p>'
            . '<button onclick="history.back()" style="margin-top:8px;padding:10px 18px;border:0;border-radius:10px;background:#f2643c;color:#fff;font-weight:600;cursor:pointer">Go back to the form</button></div>'
        );
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    /** "8M" → bytes. */
    public static function bytes(string $v): int
    {
        $v = trim($v);
        $n = (int) $v;

        return match (strtolower(substr($v, -1))) {
            'g'     => $n * 1073741824,
            'm'     => $n * 1048576,
            'k'     => $n * 1024,
            default => $n,
        };
    }

    /** Fields as PHP counts them for max_input_vars (each leaf value, nested arrays included). */
    public static function countFields(array $post): int
    {
        $n = 0;
        array_walk_recursive($post, static function () use (&$n) { $n++; });

        return $n;
    }
}
