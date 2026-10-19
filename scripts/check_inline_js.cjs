// Syntax-check the inline <script> blocks of PHP views.
//
// ── WHY ──────────────────────────────────────────────────────────────────────
// `php -l` parses the PHP and stops there. A broken JavaScript string inside a
// <script> block passes it cleanly — and takes the whole page down, because the
// browser abandons the entire block on the first syntax error. Nothing in it
// runs, including the code that hides the loading spinner and reveals the page.
//
// That is exactly how the purchase page broke: one unescaped apostrophe in
// `'...the server's response...'` ended the string early, so
// initProjectSelection() never ran and the page sat on
// "Fetching current availability & pricing…" forever. The pay-now page had the
// same class of fault at the same time (a raw newline inside a quoted string),
// and neither was visible to php -l or to reading the diff.
//
// PHP tags are substituted for harmless literals so each block parses as plain
// JS: `<?= … ?>` becomes 0, which stays valid whether it sat bare
// (`const CAP = 0;`) or inside quotes (`'0'`).
//
// Usage:  node scripts/check_inline_js.cjs [file …]
// With no arguments it checks the payment-flow views.
// Exits non-zero on the first broken block, and prints its line in the FILE.

const fs   = require('node:fs');
const vm   = require('node:vm');
const path = require('node:path');

const DEFAULT_VIEWS = [
    'app/Views/properties/purchase.php',
    'app/Views/payments/paynow.php',
    'app/Views/auth/register.php',
];

const root  = path.join(__dirname, '..');
const files = process.argv.length > 2 ? process.argv.slice(2) : DEFAULT_VIEWS;

let failures = 0;

for (const file of files) {
    const full = path.isAbsolute(file) ? file : path.join(root, file);

    if (!fs.existsSync(full)) {
        console.log(`SKIP ${file} (not found)`);
        continue;
    }

    const src = fs.readFileSync(full, 'utf8');
    // Inline blocks only — a <script src="…"> has no body to parse.
    const re  = /<script(?![^>]*\bsrc=)[^>]*>([\s\S]*?)<\/script>/gi;

    let match;
    let blocks = 0;

    while ((match = re.exec(src)) !== null) {
        blocks++;
        const startLine = src.slice(0, match.index).split('\n').length;

        const js = match[1]
            .replace(/<\?=([\s\S]*?)\?>/g, '0')   // echo tag  -> a literal
            .replace(/<\?php[\s\S]*?\?>/g, '');   // logic tag -> nothing

        try {
            new vm.Script(js, { filename: `${file} <script #${blocks}>` });
        } catch (e) {
            failures++;

            const rel  = (e.stack.match(/<script #\d+>:(\d+)/) || [])[1];
            const line = rel ? startLine + Number(rel) - 1 : '?';
            const ctx  = rel ? js.split('\n')[Number(rel) - 1] : null;

            console.log(`FAIL ${file}:${line}  (inline script block #${blocks})`);
            console.log(`     ${e.message}`);
            if (ctx) console.log(`     ${ctx.trim().slice(0, 160)}`);
        }
    }

    if (blocks === 0) {
        console.log(`note ${file}: no inline script blocks`);
    }
}

if (failures === 0) {
    console.log(`OK — inline JS parses in ${files.length} view(s)`);
}

process.exit(failures === 0 ? 0 : 1);
