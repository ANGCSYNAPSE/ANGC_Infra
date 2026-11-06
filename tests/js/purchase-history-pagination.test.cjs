const fs = require('node:fs'), vm = require('node:vm'), assert = require('node:assert/strict');
const source = fs.readFileSync('app/Views/properties/purchasehistory.php', 'utf8');
const start = source.indexOf("phTable = $('#purchaseHistoryTable').DataTable(") + "phTable = $('#purchaseHistoryTable').DataTable(".length;
const configSource = source.slice(start, source.indexOf('\n        });', start) + '\n        }'.length).replace(/<\?[\s\S]*?\?>/g, '');
for (const mobile of [true, false]) {
    const config = vm.runInNewContext('(' + configSource + ')', { phMobileScreen: { matches: mobile } });
    assert.equal(config.pageLength, mobile ? 5 : 10);
    assert(config.lengthMenu[0].includes(5));
    for (const pages of [0, 1, 2, 4]) {
        let hidden;
        const pagination = {classList:{toggle(name,value){assert.equal(name,'ph-pagination-hidden');hidden=value;}}};
        config.drawCallback.call({api:()=>({table:()=>({container:()=>({querySelector:()=>pagination})}), page:{info:()=>({pages})}})});
        assert.equal(hidden,pages<=1);
    }
}
console.log('Order history mobile/desktop defaults and empty/single/multiple-page pagination checks passed');

const cells = [{ childNodes: [] }, { childNodes: [{ cloneNode: () => ({ text: 'NG-00001' }) }] }, { childNodes: [{ cloneNode: () => ({ text: 'Investor' }) }] }];
const summary = { children: [], appendChild(node) { this.children.push(node); } };
const paymentCells = [{ dataset: {} }, { dataset: {} }];
const paymentTable = { querySelectorAll(selector) { return selector === 'thead th' ? [{ textContent: 'Date' }, { textContent: 'Paid' }] : [{ cells: paymentCells }]; } };
const body = { innerHTML: '', scrollTop: 100, querySelector: () => summary, querySelectorAll: () => [paymentTable] };
const dialog = { open: false, querySelector: () => body, showModal() { this.open = true; } };
let mobile = true, expanded = false;
const tr = { data: () => 'phchild-sale', addClass() {} };
const child = () => ({ show() { expanded = true; } });
child.isShown = () => expanded;
const row = { node: () => ({ cells }), child };
const context = {
    window: { matchMedia: () => ({ matches: mobile }) },
    document: {
        getElementById: id => id === 'phSaleDetailsDialog' ? dialog : { innerHTML: '<table>All payment details and actions</table>' },
        createElement: () => ({ children: [], appendChild(node) { this.children.push(node); } }),
    },
    phTable: { column: index => ({ header: () => ({ textContent: ['','Sale ID','Role'][index] }) }) },
    $: value => typeof value === 'string' ? { html() { return this; } } : value === body ? body : tr,
};
const detailsStart = source.indexOf('    function phOpenSaleDetails(');
vm.runInNewContext(source.slice(detailsStart, source.indexOf('    let phTable = null;', detailsStart)), context);
assert.equal(context.phOpenSaleDetails(row), body);
assert(dialog.open);
assert(body.innerHTML.includes('All payment details and actions'));
assert.equal(summary.children.length, 2);
assert.equal(summary.children[0].children[0].textContent, 'Sale ID');
assert.equal(paymentCells[0].dataset.label, 'Date');
assert.equal(paymentCells[1].dataset.label, 'Paid');
mobile = false;
context.phOpenSaleDetails(row);
assert(expanded);
console.log('Mobile/tablet popup keeps sale and payment fields; desktop expansion preserved');
