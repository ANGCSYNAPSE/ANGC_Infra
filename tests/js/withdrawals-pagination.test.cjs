const fs = require('node:fs'), vm = require('node:vm'), assert = require('node:assert/strict');
for (const name of ['index','approved','completed','rejected','history']) {
    const source = fs.readFileSync('app/Views/withdrawals/' + name + '.php','utf8');
    const marker = "const withdrawalTable = $('#withdrawaltable').DataTable(";
    const start = source.indexOf(marker) + marker.length;
    const configSource = source.slice(start, source.indexOf('\n    });',start) + '\n    }'.length).replace(/<\?[\s\S]*?\?>/g,'');
    for (const mobile of [true,false]) {
        const config = vm.runInNewContext('(' + configSource + ')',{withdrawalMobile:{matches:mobile}});
        assert.equal(config.pageLength,mobile?5:10,name);
        assert(config.lengthMenu[0].includes(5),name);
        for (const pages of [0,1,2,4]) {
            let hidden;
            const pagination={classList:{toggle(cls,value){assert.equal(cls,'wd-pagination-hidden');hidden=value;}}};
            config.drawCallback.call({api:()=>({table:()=>({container:()=>({querySelector:()=>pagination})}),page:{info:()=>({pages})}})});
            assert.equal(hidden,pages<=1,name);
        }
    }
}
console.log('All five withdrawal tables: responsive page sizes and empty/single/multiple-page pagination passed');
