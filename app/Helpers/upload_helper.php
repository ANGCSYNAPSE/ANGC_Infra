<?php

/**
 * Upload path helpers.
 *
 * Uploaded files are written under FCPATH . 'uploads'. Turning that into a URL
 * is NOT as simple as '/uploads/x.jpg', because FCPATH is not always the
 * document root:
 *
 *   Local (Herd, `spark serve`)   docroot = .../public       FCPATH = .../public
 *                                 -> a file at FCPATH/uploads/x is /uploads/x
 *
 *   Production (Hostinger)        docroot = .../public_html  FCPATH = .../public_html/public
 *                                 -> the same file is /public/uploads/x
 *
 * Hard-coding either one breaks the other, which is exactly what happened: an
 * assumed layout produced paths that 404'd on the live site. So derive the
 * prefix from what the web server actually reports.
 */

if (! function_exists('upload_url_prefix')) {
    /**
     * The URL path prefix that reaches FCPATH, e.g. '' locally or '/public'
     * where the docroot sits above CodeIgniter's public/ directory.
     */
    function upload_url_prefix(): string
    {
        static $prefix = null;

        if ($prefix !== null) {
            return $prefix;
        }

        $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
        $fcPath  = realpath(FCPATH);

        // On CLI there is no document root; assume they coincide.
        if ($docRoot === false || $fcPath === false || $docRoot === $fcPath) {
            return $prefix = '';
        }

        // FCPATH below the docroot: the difference is the prefix.
        if (strpos($fcPath, $docRoot . DIRECTORY_SEPARATOR) === 0) {
            $rel = substr($fcPath, strlen($docRoot));

            return $prefix = '/' . trim(str_replace(DIRECTORY_SEPARATOR, '/', $rel), '/');
        }

        // Anything else (symlinks, docroot below FCPATH) — no prefix is safer
        // than a wrong one, and it matches the common case.
        return $prefix = '';
    }
}

if (! function_exists('stored_upload_path')) {
    /**
     * The value to store in the database for a file just written to
     * FCPATH . 'uploads/' . $filename.
     */
    function stored_upload_path(string $filename): string
    {
        return upload_url_prefix() . '/uploads/' . $filename;
    }
}

if (! function_exists('secure_doc_url')) {
    /**
     * URL for one of a user's own document columns, served through
     * SecureFileController rather than as a static file.
     *
     * $kind is the URL segment: photo | aadhar-front | aadhar-back | pan.
     * Returns '' when there is nothing stored, so callers can keep using
     * empty() to decide whether to render anything at all.
     */
    function secure_doc_url(?string $stored, int $userId, string $kind): string
    {
        if (empty($stored)) {
            return '';
        }

        // Seed rows hold absolute placeholder URLs; nothing to protect.
        if (preg_match('#^https?://#i', $stored)) {
            return $stored;
        }

        return site_url('secure/doc/' . $userId . '/' . $kind);
    }
}

if (! function_exists('secure_receipt_url')) {
    /** URL for a payment receipt, served through SecureFileController. */
    function secure_receipt_url(?string $stored, int $paymentId): string
    {
        if (empty($stored)) {
            return '';
        }
        if (preg_match('#^https?://#i', $stored)) {
            return $stored;
        }

        return site_url('secure/receipt/' . $paymentId);
    }
}

if (! function_exists('delete_stored_upload')) {
    /** Removes a file this request stored, wherever it went. */
    function delete_stored_upload(string $stored): void
    {
        $path = private_upload_path($stored) ?? FCPATH . ltrim($stored, '/');
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

if (! function_exists('store_private_upload')) {
    /**
     * Moves an uploaded identity document or receipt OUTSIDE the document root
     * and returns the value to store.
     *
     * Profile pictures stay in public/uploads -- they are shown across team and
     * network pages to every signed-in user, and there is nothing to protect.
     * Aadhaar cards, PAN cards and payment receipts are different: while they
     * sit under the document root they are fetchable by anyone holding the URL,
     * with no login. Random filenames are obscurity, not access control.
     *
     * writable/ is outside the docroot and ships with its own deny rules, so a
     * file placed here has no URL at all. It is reachable only through
     * SecureFileController, which checks ownership first.
     *
     * The stored value is marked 'secure:<name>' so the resolver knows where to
     * look and legacy rows keep working untouched.
     */
    function store_private_upload(\CodeIgniter\HTTP\Files\UploadedFile $file, ?string $newName = null): string
    {
        $dir = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'secure_uploads';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $newName ??= $file->getRandomName();
        $file->move($dir, $newName);

        return 'secure:' . $newName;
    }
}

if (! function_exists('private_upload_path')) {
    /** Absolute path of a 'secure:<name>' value, or null if it is not one. */
    function private_upload_path(string $stored): ?string
    {
        if (strpos($stored, 'secure:') !== 0) {
            return null;
        }

        $name = basename(substr($stored, 7));
        if ($name === '' || $name === '.' || $name === '..') {
            return null;
        }

        return rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'secure_uploads' . DIRECTORY_SEPARATOR . $name;
    }
}
