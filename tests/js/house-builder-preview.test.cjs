const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const source = fs.readFileSync('app/Views/properties/purchase.php', 'utf8');
const start = source.indexOf('function hbSceneHtml(');
const scene = source.slice(start, source.indexOf('\n//', start));
const context = { window: { HB_SEL: { floors: 0 } }, HB_FLOOR_NAMES: ['Ground', 'First', 'Second'] };
vm.createContext(context);
vm.runInContext(source.slice(source.indexOf('function hbAvailableOnFloor('), source.indexOf('function hbRoomList(')), context);
vm.runInContext(scene, context);
for (let floors = 0; floors <= 2; floors++) {
    context.window.HB_SEL.floors = floors;
    const html = context.hbSceneHtml(false);
    assert.equal((html.match(/data-mumty/g) || []).length, 1);
    assert.equal((html.match(/data-balcony/g) || []).length, floors);
    assert(!html.includes('room'));
    for (let f = 0; f <= floors; f++) assert(html.includes(context.HB_FLOOR_NAMES[f] + ' floor'));
}
assert(/h \+= hbFloorDetailsHtml\(\);\s+return h \+ \(hbPlanNote/.test(source));
assert(source.includes('Choose Material'));
console.log('House builder preview and uploaded-plan material checks passed');

const rooms = [
    { id: 'wash', name: 'Washroom', included: 1, max: 3, extra_price: 80000 },
    { id: 'pooja', name: 'Pooja room', included: 0, max: 1, extra_price: 0 },
];
Object.assign(context, {
    hbRoomSets: () => rooms,
    hbEsc: value => String(value),
    hbInr: value => String(value),
    hbRoomList: (room, floor) => Array.from({ length: room.id === 'wash' ? floor + 1 : 0 }),
    hbQtyHtml: (attrs, count) => '<span ' + attrs + '>' + count + '</span>',
});
context.window.HB_SEL.options = { flooring: 'basic' };
context.window.HB = { groups: [{ id: 'flooring', name: 'Flooring', options: [{ id: 'basic', label: 'Basic', price: 0 }, { id: 'marble', label: 'Marble', price: 100 }] }] };
context.safeNum = Number;
vm.runInContext(source.slice(source.indexOf('function hbHiddenFloorItems('), source.indexOf('let hbActiveFloor = -1;')), context);
vm.runInContext(source.slice(source.indexOf('let hbActiveFloor = -1;'), source.indexOf('function hbAddonsHtml()')), context);
let html = context.hbFloorDetailsHtml();
assert.equal((html.match(/role="tab"/g) || []).length, 3);
assert(!html.includes('data-room='));
assert(!html.includes('aria-selected="true"'));
vm.runInContext('hbActiveFloor = 0', context);
html = context.hbFloorDetailsHtml();
assert(html.includes('data-room="wash" data-floor="0"'));
assert(html.includes('data-room="pooja" data-floor="0"'));
assert(!html.includes('Additional Add') && !html.includes('hbAdditionalRoom'));
context.hbFloorOptions()[1].flooring = 'marble';
assert.equal(context.hbFloorOptions()[0].flooring, 'basic');
vm.runInContext('hbActiveFloor = 1', context);
html = context.hbFloorDetailsHtml();
assert(html.includes('data-material-floor="1"'));
assert(html.includes('value="marble" selected'));
assert(html.includes('data-room="wash" data-floor="1"'));
context.window.HB_SEL.floors = 0;
html = context.hbFloorDetailsHtml();
assert.equal((html.match(/role="tab"/g) || []).length, 1);
assert(!html.includes('data-material-floor='));
vm.runInContext('hbActiveFloor = 0', context);
html = context.hbFloorDetailsHtml();
assert(html.includes('data-material-floor="0"'));
console.log('Per-floor material and room controls passed');

context.hbQueue = () => {};
const changeStart = source.indexOf('function hbDialogChange(');
vm.runInContext(source.slice(changeStart, source.indexOf('\n//', changeStart)), context);
context.window.HB_SEL.rooms = { wash: { 0: [[], []], 1: [[]] } };
const beforeRooms = JSON.stringify(context.window.HB_SEL.rooms);
context.window.HB_SEL.floors = 1;
context.hbDialogChange({ target: { dataset: { hbGroup: 'flooring', materialFloor: '1' }, value: 'marble' } });
assert.equal(context.hbFloorOptions()[0].flooring, 'marble');
assert.equal(context.hbFloorOptions()[1].flooring, 'marble');
assert.equal(context.window.HB_SEL.options.flooring, 'marble');
context.window.HB_SEL.floors = 3;
assert.equal(context.hbFloorOptions()[3].flooring, 'marble');
context.hbDialogChange({ target: { dataset: { hbGroup: 'flooring', materialFloor: '0' }, value: '' } });
assert(Object.values(context.hbFloorOptions()).every(choices => choices.flooring === ''));
assert.equal(JSON.stringify(context.window.HB_SEL.rooms), beforeRooms);
console.log('Material sync across current and future floors passed; room quantities preserved');

rooms.push({id:'kitchen', name:'Kitchen', floors:[0], included:1, max:1});
context.window.HB.groups.push({id:'kitchen', name:'Kitchen', options:[], floors:null});
context.window.HB_SEL.floors = 1;
assert(context.hbMaterialsHtml(0).includes('Kitchen'));
assert(!context.hbMaterialsHtml(1).includes('Kitchen'));
assert.equal(context.hbAvailableOnFloor({name:'Wiring', floors:[0]},1,true), false);
assert.equal(context.hbAvailableOnFloor({name:'Flooring', floors:null},1,true), true);
const breakdownStart = source.indexOf('function hbBreakdownHtml(');
vm.runInContext(source.slice(breakdownStart, source.indexOf('function hbRenderTotals()',breakdownStart)),context);
const q = {units:100,plot_rate:10,plot_cost:1000,built_up_sqft:900,build_rate:100,construction:90000,floors:[],taxes:[],total:91300,
options:[{group_id:'g',option_id:'o',group:'Wiring',label:'Havells',price:100},{group_id:'g',option_id:'o',group:'Wiring',label:'Havells',price:100}],
rooms:[{room_id:'wash',room:'Washroom',added:0,chosen:[{brand:'Jaquar',name:'Tap',price:50},{brand:'Jaquar',name:'Tap',price:50}]}]};
const breakdown = context.hbBreakdownHtml(q);
assert.equal((breakdown.match(/Wiring: Havells/g)||[]).length,1);
assert.equal((breakdown.match(/Washroom: Jaquar Tap/g)||[]).length,1);
assert.equal((breakdown.match(/\(\+1\)/g)||[]).length,2);
assert(breakdown.includes('<span>200</span>'));
console.log('Floor availability and grouped price lines passed');

assert.equal(context.hbHiddenFloorItems(1).filter(item => item.key === 'kitchen').length,1);
context.hbNewRoomGoods = () => [];
vm.runInContext(source.slice(source.indexOf('function hbRoomList('),source.indexOf('function hbHiddenFloorItems(')),context);
context.hbAddHiddenFloorItem(1,'kitchen');
assert(context.hbMaterialsHtml(1).includes('Kitchen'));
assert(context.hbAvailableOnFloor(rooms.find(r=>r.id==='kitchen'),1));
assert.equal(context.hbRoomList(rooms.find(r=>r.id==='kitchen'),1).length,1);
assert(!context.hbHiddenFloorItems(1).some(item=>item.key==='kitchen'));
assert(!context.hbAvailableOnFloor(rooms.find(r=>r.id==='kitchen'),2));
context.hbAddHiddenFloorItem(1,'kitchen');
assert.equal(context.window.HB_SEL.floor_additions[1].length,1);
context.hbAddHiddenFloorItem(1,'unknown name');
assert.equal(context.window.HB_SEL.floor_additions[1].length,1);
console.log('Hidden item deduplication, linked additions and floor isolation passed');
