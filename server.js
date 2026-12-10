// Servidor estático local, sin dependencias externas.
const http = require('node:http');
const fs = require('node:fs');
const path = require('node:path');
const types = {'.html':'text/html; charset=utf-8','.css':'text/css; charset=utf-8','.js':'text/javascript; charset=utf-8'};
http.createServer((req,res)=>{
  const url = new URL(req.url,'http://localhost');
  const name = url.pathname === '/' ? 'index.html' : url.pathname.slice(1);
  if (!/^(index\.html|src\/[a-z]+\.(css|js))$/.test(name)) {res.writeHead(404);return res.end('No encontrado');}
  fs.readFile(path.join(__dirname,name),(err,data)=>{
    if(err){res.writeHead(404);return res.end('No encontrado');}
    res.writeHead(200,{'Content-Type':types[path.extname(name)],'Cache-Control':'no-store'});res.end(data);
  });
}).listen(Number(process.env.PORT)||8000,'127.0.0.1',()=>console.log('CampusFlow: http://localhost:'+(process.env.PORT||8000)));
