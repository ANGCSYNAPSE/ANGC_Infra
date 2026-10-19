const fs = require('fs'), vm = require('vm'), assert = require('assert');
class File {constructor(name,size,type='image/png') {Object.assign(this,{name,size,type});}}
class FormData {
 constructor(form) {this.data=new Map(form);}
 entries(){return this.data.entries();}
 set(key,value,name){this.data.set(key,{...value,name});}
}
let encoded=0, revoked=0;
const token={name:'csrf_test_name',value:'old'};
const canvas={getContext(){return {fillRect(){},drawImage(){}};},toBlob(cb,type,quality){encoded++;cb({size:1000000,type});}};
class Image {naturalWidth=3000; naturalHeight=3000; set src(value){this.onload();}}
const context={window:{},FormData,File,Image,URL:{createObjectURL(){return 'blob:test';},revokeObjectURL(){revoked++;}},document:{createElement(){return canvas;},querySelectorAll(){return [token];}}};
vm.runInNewContext(fs.readFileSync('public/assets/js/admin-user-upload.js','utf8'),context);
(async()=>{
 const helper=context.window.AdminUserUpload;
 const limits={file:2*1024*1024,post:8*1024*1024};
 const big=['picture','panimage','aadharfimage','aadharbimage'].map(k=>[k,new File(k+'.png',3020000)]);
 const data=await helper.prepare([...big,['csrf_test_name','token']],limits);
 assert.equal(encoded,4); assert.equal(revoked,4);
 assert.equal(data.data.get('csrf_test_name'),'token');
 assert([...data.entries()].filter(([,v])=>v.size).every(([,v])=>v.size<=limits.file));
 const small=new File('small.png',1000);
 const result=await helper.prepare([['picture',small]],limits);
 assert.equal(result.data.get('picture'),small); assert.equal(encoded,4);
 await assert.rejects(helper.prepare([['picture',new File('large.gif',9000000,'image/gif')]],limits),/too large/);
 helper.refresh({csrfName:token.name,csrfHash:'fresh'}); assert.equal(token.value,'fresh');
 assert(helper.error({status:413}).includes('limit'));
 assert(helper.error({status:403}).includes('Reload'));
 console.log('PASS: four 3 MB uploads prepared below limits, small files preserved, oversized unsupported files rejected, multipart fields retained, CSRF and error feedback. Canvas encoding mocked.');
})().catch(e=>{console.error(e);process.exitCode=1;});
