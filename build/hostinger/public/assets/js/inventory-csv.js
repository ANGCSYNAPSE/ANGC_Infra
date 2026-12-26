(function (root) {
    'use strict';
    function parse(text) {
        text = text.replace(/^\uFEFF/, '');
        const rows = []; let row = [], cell = '', quoted = false, closed = false;
        for (let i = 0; i <= text.length; i++) {
            const c = i === text.length ? '\n' : text[i];
            if (quoted) {
                if (i === text.length) throw new Error('A quoted value is not closed.');
                if (c === '"') {
                    if (text[i + 1] === '"') { cell += '"'; i++; }
                    else { quoted = false; closed = true; }
                } else cell += c;
            } else if (c === ',' || c === '\n' || c === '\r') {
                row.push(cell.trim()); cell = ''; closed = false;
                if (c !== ',') {
                    if (row.some(Boolean)) rows.push(row);
                    row = [];
                    if (c === '\r' && text[i + 1] === '\n') i++;
                }
            } else if (c === '"' && cell === '' && !closed) quoted = true;
            else {
                if (c === '"' || (closed && c.trim())) throw new Error('Invalid CSV quotes. Please use the template.');
                cell += c;
            }
        }
        return rows;
    }
    function groups(text, types, existing = []) {
        const rows = parse(text);
        if (rows.length < 2) throw new Error('The CSV has no plots or houses.');
        if (rows.length > 10001) throw new Error('Upload up to 10,000 properties at a time.');
        const headers = rows.shift().map(h => h.toLowerCase());
        const allowed = ['plot_no', 'block', 'size_value', 'type', 'house_type', 'facing', 'plc_type', 'khasra_no', 'is_corner'];
        if (new Set(headers).size !== headers.length || headers.some(h => !allowed.includes(h))) throw new Error('Unknown or repeated column. Please use the template.');
        if (!headers.includes('plot_no') || !headers.includes('size_value')) throw new Error('The CSV needs plot_no and size_value columns.');
        const seen = new Set(existing.map(key)); const result = new Map();
        rows.forEach((r, index) => {
            const fail = message => { throw new Error(`CSV row ${index + 2}: ${message}`); };
            if (r.length !== headers.length) fail('The number of columns does not match the header.');
            const v = Object.fromEntries(headers.map((h, i) => [h, r[i]]));
            let block = v.block || '', number = v.plot_no;
            const full = /^(.*)-(\d+)$/.exec(number);
            if (full) {
                if (block && block.toLowerCase() !== full[1].toLowerCase()) fail('The block does not match the plot number.');
                block = block || full[1]; number = full[2];
            }
            if (!/^\d+$/.test(number) || Number(number) < 1 || Number(number) > 999999999) fail('Use a number such as 4 or a block number such as A-004.');
            number = Number(number);
            if (block.length > 20 || (v.khasra_no || '').length > 100) fail('Block or khasra number is too long.');
            const identity = key(block ? `${block}-${number}` : String(number));
            if (seen.has(identity)) fail(`Plot ${block ? block + '-' : ''}${number} is already saved or entered.`);
            seen.add(identity);
            if (!/^\d+(\.\d{1,2})?$/.test(v.size_value) || Number(v.size_value) <= 0) fail('Enter a positive size with up to two decimal places.');
            const size = Number(v.size_value);
            let type = v.type || 'plot';
            if (v.house_type) {
                if (type !== 'house' && type !== 'bld') fail('For a house type, set type to house or bld.');
                type += ':' + v.house_type;
            }
            const option = types.find(t => t.value === type);
            if (!option) fail('Choose this property type in the project first. For houses, add the matching House Type first.');
            if (type.includes(':') && Number(option.size) !== size) fail('The size must match the selected House Type.');
            const facing = v.facing || '', plc = (v.plc_type || 'none').toLowerCase();
            if (!['', 'East', 'West', 'North', 'South', 'North-East', 'North-West', 'South-East', 'South-West'].includes(facing)) fail('Facing must match a choice in the table, such as East.');
            if (!['none', 'single', 'double'].includes(plc)) fail('PLC must be none, single or double.');
            const corner = (v.is_corner || '0').toLowerCase();
            if (!['0', '1', 'yes', 'no', 'true', 'false'].includes(corner)) fail('is_corner must be 0 or 1.');
            const group = {block, size, type, facing, plc, khasra: v.khasra_no || '', corner: ['1', 'yes', 'true'].includes(corner) ? '1' : '0'};
            const groupKey = JSON.stringify(group);
            if (!result.has(groupKey)) result.set(groupKey, {...group, numbers: []});
            result.get(groupKey).numbers.push(number);
        });
        return [...result.values()].flatMap(g => {
            const chunks = [];
            for (let i = 0; i < g.numbers.length; i += 2000) chunks.push({...g, numbers: g.numbers.slice(i, i + 2000)});
            return chunks;
        });
    }
    // "1-10, 13, 18, 19-25" -> the 19 numbers it names; same rules as InventoryGroupService::numbers().
    function numbers(value) {
        const parts = String(value).trim().replace(/(\d)\s*-\s*(\d)/g, '$1-$2').split(/[,\s]+/).filter(Boolean);
        const out = new Set();
        for (const part of parts) {
            const m = /^([1-9]\d{0,8})(?:-([1-9]\d{0,8}))?$/.exec(part);
            if (!m) return {numbers: [], error: 'Use numbers separated by commas, or a range such as 1-10.'};
            const from = Number(m[1]), to = Number(m[2] || m[1]);
            if (from > to) return {numbers: [], error: `Write the range ${part} from the lower number, e.g. ${to}-${from}.`};
            if (to - from + out.size >= 2000) return {numbers: [], error: 'Use up to 2,000 numbers per row.'};
            for (let n = from; n <= to; n++) {
                if (out.has(n)) return {numbers: [], error: `Number ${n} is repeated. Enter each number only once.`};
                out.add(n);
            }
        }
        return {numbers: [...out], error: ''};
    }
    function key(value) {
        return String(value).trim().toLowerCase().replace(/(^|-)0*(\d+)$/, (_, prefix, n) => prefix + Number(n));
    }
    const api = {parse, groups, key, numbers};
    if (typeof module !== 'undefined' && module.exports) module.exports = api;
    else root.InventoryCsv = api;
})(typeof window === 'undefined' ? globalThis : window);
