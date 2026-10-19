const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const path = require('node:path');

const page = fs.readFileSync(path.join(__dirname, '../app/Views/properties/purchase.php'), 'utf8');
const start = page.lastIndexOf('<script>') + '<script>'.length;
const source = page.slice(start, page.indexOf('</script>', start));

for (const hasButton of [false, true]) {
    for (const readyState of ['loading', 'complete']) {
        const nodes = new Map();
        let ready;
        const document = {
            readyState,
            getElementById(id) {
                if (id === 'openPlotMapBtn' && !hasButton) return null;
                if (!nodes.has(id)) nodes.set(id, {
                    listeners: [], style: {},
                    addEventListener(event) { this.listeners.push(event); },
                });
                return nodes.get(id);
            },
            addEventListener(event, callback) { if (event === 'DOMContentLoaded') ready = callback; },
        };
        vm.runInNewContext(source, { document, window: {} });
        if (ready) ready();
        if (hasButton) assert(nodes.get('openPlotMapBtn').listeners.includes('click'));
        else assert.equal(nodes.get('pm_stage').listeners.length, 0);
    }
}
console.log('PASS: broker and plot-purchase map initialization, before and after DOM ready.');
