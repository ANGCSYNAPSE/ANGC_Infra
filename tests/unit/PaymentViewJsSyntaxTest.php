<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * The inline <script> blocks of the payment views must parse.
 *
 * ── THE BUG THIS GUARDS ──────────────────────────────────────────────────────
 * A browser abandons an ENTIRE <script> block on its first syntax error, so one
 * bad string literal stops every function in it from being defined. On the
 * purchase page that includes initProjectSelection(), which hides the loading
 * spinner and reveals the form — so the page sat on "Fetching current
 * availability & pricing…" forever, with a blank screen behind it.
 *
 * Neither `php -l` nor a careful read of the diff catches this: the PHP is
 * valid, and an unescaped apostrophe inside a quoted JS string looks like
 * prose. Two views broke this way at once and both looked fine.
 *
 * Parsing is delegated to node, because only a real JS parser can answer this
 * honestly. Where node is unavailable the test skips rather than pretending to
 * pass — CI with node installed is what enforces it.
 */
final class PaymentViewJsSyntaxTest extends CIUnitTestCase
{
    public function testInlineScriptBlocksInThePaymentViewsParse(): void
    {
        $root   = rtrim(ROOTPATH, DIRECTORY_SEPARATOR);
        $script = $root . DIRECTORY_SEPARATOR . 'scripts' . DIRECTORY_SEPARATOR . 'check_inline_js.cjs';

        $this->assertFileExists($script, 'The inline-JS checker is missing.');

        exec('node --version 2>&1', $probe, $probeStatus);
        if ($probeStatus !== 0) {
            $this->markTestSkipped('node is not available, so the JS cannot be parsed here.');
        }

        $output = [];
        $status = 0;
        exec('node ' . escapeshellarg($script) . ' 2>&1', $output, $status);

        $this->assertSame(
            0,
            $status,
            "A payment view has a JavaScript syntax error. The browser drops the whole\n"
            . "script block, so the page never initialises — it just shows its loading\n"
            . "spinner forever.\n\n" . implode("\n", $output)
        );
    }
}
