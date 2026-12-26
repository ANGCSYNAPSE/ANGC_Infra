<?php

if (!function_exists('inr_number')) {
    /**
     * Formats a number in the Indian numbering system (lakh / crore grouping):
     * 2200000 → "22,00,000.00", not the Western "2,200,000.00". The rupee
     * symbol is NOT included — add &#8377; in the template where wanted, so
     * this stays usable for plain figures too.
     */
    function inr_number($amount, int $decimals = 2): string
    {
        $amount = (float) $amount;
        $neg    = $amount < 0;
        $plain  = number_format(abs($amount), $decimals, '.', '');
        $parts  = explode('.', $plain);
        $int    = $parts[0];
        $frac   = isset($parts[1]) ? '.' . $parts[1] : '';

        $last3 = substr($int, -3);
        $rest  = substr($int, 0, -3);
        if ($rest !== '') {
            // Group the remaining digits in pairs (Indian style).
            $rest  = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $last3 = ',' . $last3;
        }

        return ($neg ? '-' : '') . $rest . $last3 . $frac;
    }
}

if (!function_exists('inr')) {
    /**
     * Indian-grouped amount prefixed with the rupee symbol, as an HTML entity
     * so it renders in Dompdf (&#8377; = ₹). e.g. inr(2200000) → "₹ 22,00,000.00".
     */
    function inr($amount, int $decimals = 2): string
    {
        return '&#8377; ' . inr_number($amount, $decimals);
    }
}

if (!function_exists('gs_watermark_datauri')) {
    /**
     * The GS logo as a base64 data URI, for embedding as a PDF watermark so the
     * document is self-contained (no external file fetch at render time).
     * Cached per request. Empty string if the asset is missing, so a template
     * can guard with a simple truthiness check.
     */
    function gs_watermark_datauri(): string
    {
        static $uri = null;
        if ($uri !== null) {
            return $uri;
        }
        $path = FCPATH . 'assets/images/gs-watermark.jpg';
        if (!is_file($path)) {
            return $uri = '';
        }

        return $uri = 'data:image/jpeg;base64,' . base64_encode((string) file_get_contents($path));
    }
}

if (!function_exists('gs_pdf_watermark_html')) {
    /**
     * A centred, faint GS watermark fixed on every page of a Dompdf document.
     * Drop it just inside <body>. No-op when the asset is missing.
     */
    function gs_pdf_watermark_html(float $opacity = 1.0): string
    {
        $uri = gs_watermark_datauri();
        if ($uri === '') {
            return '';
        }

        // The JPEG is a JPEG on purpose: Dompdf embeds JPEGs without the GD
        // extension (PNG embedding requires GD, which is not guaranteed on the
        // host). Its faintness is baked into the pixels, so no CSS opacity is
        // relied upon. z-index keeps it behind the document content.
        return '<div style="position:fixed; top:0; left:0; width:100%; height:100%; text-align:center; z-index:-100;">'
             . '<img src="' . $uri . '" style="width:60%; max-width:420px; margin-top:32%; opacity:' . $opacity . ';">'
             . '</div>';
    }
}
