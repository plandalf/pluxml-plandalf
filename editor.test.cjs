const assert = require('node:assert/strict');
const fields = [
    ['type','checkout','checkout embed timer'], ['link','https://example.org/a-b','checkout embed'],
    ['label','Buy "now"','checkout'], ['timer','spring','timer'], ['frame','bar','timer']
].map(([field,value,kinds]) => ({
    dataset:{field},value,parentElement:{parentElement:{dataset:{for:kinds},style:{}}}
}));
const [type] = fields;
let refresh, insert, result;
type.addEventListener = (_,fn) => refresh = fn;
const error = {};
const box = {
    querySelector: s => s.includes('type') ? type : s.includes('alert') ? error : {addEventListener: (_,fn) => insert = fn},
    querySelectorAll: s => s.includes('for') ? fields.map(f => f.parentElement.parentElement) : fields
};
const area = {setRangeText: s => result=s, dispatchEvent(){},focus(){}};
global.document = {querySelector:s=>s==='#id_content'?area:box};
require('./editor.js');
insert();
assert.match(result,/<!-- \[plandalf-checkout link="https%3A%2F%2Fexample.org%2Fa%2Db" label="Buy%20%22now%22"\] -->/);
type.value='embed'; refresh(); insert();
assert.match(result,/plandalf-embed/);
assert.ok(!result.includes('label='));
type.value='timer'; refresh(); insert();
assert.match(result,/plandalf-timer timer="spring" frame="bar"/);
fields[3].value='../bad';refresh();insert();
assert.equal(error.hidden,false);
console.log('Editor checks passed');
