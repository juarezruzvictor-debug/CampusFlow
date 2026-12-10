const fs=require('node:fs');const {execFileSync}=require('node:child_process');
for(const f of ['server.js','check.js','build.js',...['src','tests'].flatMap(d=>fs.existsSync(d)?fs.readdirSync(d).filter(f=>f.endsWith('.js')).map(f=>d+'/'+f):[])]) execFileSync(process.execPath,['--check',f]);
console.log('Sintaxis correcta');
