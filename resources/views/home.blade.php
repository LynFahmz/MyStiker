@verbatim
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">@endverbatim
<meta name="csrf" content="{{ csrf_token() }}"><meta name="simpan-url" content="{{ route('stickers.store') }}">@verbatim
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>MyStiker: Buat Stiker WA Online</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#2b1550;--coral:#ff4f6d;--sun:#ffd23f;--sky:#e8f1ff;--white:#fff}
*{box-sizing:border-box;margin:0}
body{font-family:Nunito,sans-serif;color:var(--ink);background:var(--white);line-height:1.6}
h1,h2,h3,.logo{font-family:Fredoka,sans-serif;line-height:1.15}
nav,section,footer{padding:20px max(20px,calc(50% - 540px))}
nav{display:flex;justify-content:space-between;align-items:center}
.logo{font-size:28px;font-weight:700}
nav{position:relative;flex-wrap:wrap;gap:10px}
.logo{color:var(--ink);text-decoration:none}
.link,.dark{font:700 16px Nunito,sans-serif;background:none;border:0;color:var(--ink);padding:10px 14px;border-radius:10px;cursor:pointer}
.link[aria-expanded=true]{background:var(--sky)}
.dark{background:var(--ink);color:#fff}
#mega{position:absolute;top:100%;left:max(10px,calc(50% - 540px));right:max(10px,calc(50% - 540px));background:#fff;border:2px solid var(--ink);border-radius:18px;box-shadow:0 18px 40px #2b155033;padding:20px;z-index:9;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;max-height:75vh;overflow:auto}
#mega:not([hidden]){display:grid}
#mega h3{font-size:17px;color:#776a99;margin-bottom:8px}
.item{display:flex;gap:12px;width:100%;text-align:left;background:none;border:0;padding:8px;border-radius:12px;font:inherit;color:var(--ink);cursor:pointer}
.item:hover{background:var(--sky)}.item i{font-style:normal;font-size:26px}.item small{display:block}
.hero{position:relative}
.float{position:absolute;background:var(--ink);color:#fff;border-radius:22px;padding:18px;font:700 20px Fredoka;box-shadow:0 14px 30px #2b155044}
.float b{display:block;font-size:64px}
@media(max-width:1250px){.float{display:none}}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-top:20px}
.cards div{border:3px solid var(--ink);border-radius:20px;padding:20px}
.cards b{display:block;font:700 22px Fredoka}
details{border-bottom:2px solid #ddd5ee;padding:14px 0}summary{font-weight:700;cursor:pointer}
dialog{margin:auto;border:3px solid var(--ink);border-radius:20px;padding:24px;width:min(92vw,360px);color:var(--ink)}
dialog::backdrop{background:#2b155099}
.hero{background:var(--sky);text-align:center;padding-top:44px;padding-bottom:56px}
h1{font-size:clamp(34px,6vw,60px);margin-bottom:12px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:28px;margin-top:36px;text-align:left}
.box{background:var(--white);border:3px solid var(--ink);border-radius:24px;padding:20px;box-shadow:8px 8px 0 var(--ink)}
canvas{width:100%;max-width:420px;display:block;margin:auto;touch-action:none;cursor:grab;border-radius:12px;background:repeating-conic-gradient(#e4e4ea 0 25%,#fff 0 50%) 0 0/24px 24px}
.drop{display:block;border:3px dashed #a99bc4;border-radius:16px;padding:28px;text-align:center;cursor:pointer}
.drop.over{background:#fff4cc}
label{display:block;font-weight:700;margin-top:14px}
input[type=text],input[type=email],input[type=password],select,input[type=range]{width:100%;font:inherit;margin-top:4px}
input[type=text],input[type=email],input[type=password],select{padding:10px;border:2px solid #cfc6e0;border-radius:10px}
.btn{font:700 17px Fredoka,sans-serif;background:var(--coral);color:var(--ink);border:3px solid var(--ink);border-radius:99px;padding:11px 22px;cursor:pointer;margin-top:14px;width:100%}
.btn.alt{background:var(--sun)}
.btn:disabled{opacity:.45;cursor:not-allowed}
:focus-visible{outline:3px solid var(--coral);outline-offset:3px}
h2{font-size:32px;margin-bottom:8px}
ol{padding-left:22px;font-size:18px}li{margin-bottom:10px}
footer{background:var(--ink);color:#fff;text-align:center}
</style>
</head>
<body>
<nav><a class="logo" href="#">MyStiker</a><span id="menus"></span>
<span>@endverbatim
@auth <a class="link" href="{{ route('stickers.index') }}">Stiker Saya</a>@if(auth()->user()->is_admin)<a class="link" href="{{ route('admin.index') }}">Admin</a>@endif
<form method="post" action="{{ route('logout') }}" style="display:inline">@csrf<button class="link">Keluar</button></form>
@else <a class="link" href="{{ route('login') }}">Masuk</a><a class="link" href="{{ route('register') }}">Daftar</a> @endauth
<button class="dark" id="mulai">Mulai membuat</button>@verbatim</span>
<div id="mega" hidden></div></nav>
<section class="hero" id="buat">
  <div class="float" style="left:40px;top:60px;transform:rotate(-8deg)"><b>🐱</b>Halo!</div>
  <div class="float" style="right:40px;top:110px;transform:rotate(7deg)"><b>🚀</b>Gas terus</div>
  <h1>Buat Stiker WA Online Gratis</h1>
  <p>Ubah foto favoritmu jadi stiker dalam hitungan menit, tanpa keahlian mengedit.</p>
  <div class="grid">
    <div class="box">
      <canvas id="c" width="512" height="512" aria-label="Pratinjau stiker"></canvas>
      <p style="text-align:center">Geser gambar, tulisan, atau emoji untuk mengatur posisinya.</p>
    </div>
    <div class="box">
      <label class="drop" id="drop" tabindex="0">📤 <b>Unggah gambar</b><br>Klik atau seret foto ke sini
        <input type="file" id="file" accept="image/*" hidden></label>
      <label>Tulisan stiker<input type="text" id="text" maxlength="24" placeholder="Contoh: Semangat!"></label>
      <label>Putar tulisan<input type="range" id="putar" min="-180" max="180" value="0"></label>
      <label>Miringkan tulisan<input type="range" id="miring" min="-40" max="40" value="0"></label>
      <label><input type="checkbox" id="balik"> Balik tulisan seperti cermin</label>
      <label>Bentuk<select id="shape"><option value="40">Kotak membulat</option><option value="256">Lingkaran</option><option value="0">Kotak</option></select></label>
      <label>Perbesar<input type="range" id="zoom" min="1" max="3" step="0.01" value="1"></label>
      <label><input type="checkbox" id="cut"> Hapus latar polos</label>
      <label>Warna garis tepi<input type="color" id="color" value="#ffffff" style="display:block"></label>
      <label>Filter<select id="filter"><option value="none">Asli</option><option value="grayscale(1)">Hitam putih</option><option value="sepia(.8)">Klasik</option><option value="saturate(1.8)">Warna cerah</option></select></label>
      <label>Emoji<select id="emoji"><option value="">Tanpa emoji</option><option>😎</option><option>❤️</option><option>✨</option><option>🎉</option><option>😂</option></select></label>
      <button class="btn" id="save" disabled>Unduh stiker</button>
      @endverbatim
@auth <button class="btn alt" id="simpan" disabled>Simpan ke galeri</button> @else <p><a href="{{ route('login') }}">Masuk</a> untuk menyimpan stiker.</p> @endauth
@verbatim
      <label>Suara (opsional)<input type="file" id="audio" accept="audio/*" style="display:block"></label>
      <button class="btn alt" id="video" disabled>Unduh stiker audio</button>
      <p id="msg" role="status"></p>
    </div>
  </div>
</section>

<section id="cara"><h2>Cara pakai MyStiker</h2><ol>
<li><b>Unggah foto.</b> Klik kotak unggah atau seret foto ke sana.</li>
<li><b>Atur posisi.</b> Geser gambar di pratinjau dan perbesar sesuai selera.</li>
<li><b>Hias.</b> Tambahkan tulisan, emoji, filter, dan warna garis tepi.</li>
<li><b>Unduh.</b> Tekan “Unduh stiker”, atau pilih audio lalu “Unduh stiker audio”.</li>
<li><b>Pasang di WhatsApp.</b> Buka menu stiker, pilih “Buat stiker”, lalu pilih file tadi.</li></ol></section>
<section id="fitur" style="background:var(--sky)"><h2>Yang bikin MyStiker seru</h2><div class="cards">
<div><b>✂️ Hapus latar polos</b>Paling rapi untuk foto berlatar satu warna.</div>
<div><b>🖍️ Garis tepi warna</b>Pilih warna bingkai sesukamu.</div>
<div><b>🔊 Stiker bersuara</b>Foto dan audio digabung jadi video pendek.</div>
<div><b>💬 Ucapan siap pakai</b>Pilih dari menu Solusi, tulisan langsung terisi.</div></div></section>
<section id="tanya"><h2>Tanya jawab</h2>
<details><summary>Apakah gratis?</summary>Ya, semua fitur di halaman ini gratis.</details>
<details><summary>Apakah foto saya dikirim ke server?</summary>Foto diolah di browser. Hanya stiker yang kamu simpan ke galeri yang dikirim ke server.</details>
<details><summary>Kenapa tombol suara tidak ada di WhatsApp saya?</summary>Fitur stiker bersuara masih dirilis bertahap.</details></section>
<footer>MyStiker. Buat stiker yang sopan dan saling menghargai.</footer>

<script>
const $=id=>document.getElementById(id), c=$('c'), g=c.getContext('2d');
let img=null,x=0,y=0,last=null,drag=null;
const pos={text:[256,450],emoji:[420,120]};

let cutImg=null;
function cutout(i){
  const k=Math.min(1,700/Math.max(i.width,i.height)),v=document.createElement('canvas');
  const w=v.width=Math.round(i.width*k),h=v.height=Math.round(i.height*k),q=v.getContext('2d');
  q.drawImage(i,0,0,w,h);
  const d=q.getImageData(0,0,w,h),a=d.data,bg=[a[0],a[1],a[2]],seen=new Uint8Array(w*h),st=[];
  for(let n=0;n<w;n++)st.push(n,(h-1)*w+n);
  for(let n=0;n<h;n++)st.push(n*w,n*w+w-1);
  while(st.length){
    const p=st.pop();if(p<0||p>=w*h||seen[p])continue;seen[p]=1;
    const o=p*4;if(Math.abs(a[o]-bg[0])+Math.abs(a[o+1]-bg[1])+Math.abs(a[o+2]-bg[2])>60)continue;
    a[o+3]=0;st.push(p-w,p+w);if(p%w)st.push(p-1);if(p%w<w-1)st.push(p+1);
  }
  q.putImageData(d,0,0);return v;
}
function draw(){
  g.clearRect(0,0,512,512);g.textAlign='center';
  if(!img){g.fillStyle='#2b1550';g.font='700 34px Fredoka,sans-serif';g.fillText('Stikermu muncul di sini',256,265);return;}
  const bebas=$('cut').checked,r=+$('shape').value,col=$('color').value;
  if(bebas&&!cutImg)cutImg=cutout(img);
  const pic=bebas?cutImg:img;
  const s=(bebas?Math.min(440/pic.width,440/pic.height):Math.max(512/pic.width,512/pic.height))*$('zoom').value;
  const w=pic.width*s,h=pic.height*s,px=(512-w)/2+x,py=(512-h)/2+y;
  const path=p=>{g.beginPath();g.roundRect(p,p,512-2*p,512-2*p,Math.max(0,r-p));};
  g.save();
  if(bebas){
    const m=document.createElement('canvas');m.width=m.height=512;
    const q=m.getContext('2d');q.drawImage(pic,px,py,w,h);
    q.globalCompositeOperation='source-in';q.fillStyle=col;q.fillRect(0,0,512,512);
    for(let n=0;n<24;n++)g.drawImage(m,Math.cos(n*Math.PI/12)*12,Math.sin(n*Math.PI/12)*12);
  }else{path(4);g.fillStyle=col;g.fill();path(18);g.clip();}
  g.filter=$('filter').value;g.drawImage(pic,px,py,w,h);g.restore();
  g.font='96px sans-serif';g.fillStyle='#000';g.fillText($('emoji').value,...pos.emoji);
  const t=$('text').value;
  if(t){g.font='700 56px Fredoka,sans-serif';g.lineWidth=12;g.lineJoin='round';g.strokeStyle='#2b1550';g.fillStyle='#fff';
    g.save();g.translate(pos.text[0],pos.text[1]-20);g.rotate($('putar').value*Math.PI/180);
    g.transform(1,0,-Math.tan($('miring').value*Math.PI/180),1,0,0);if($('balik').checked)g.scale(-1,1);
    g.strokeText(t,0,20,430);g.fillText(t,0,20,430);g.restore();}
}

function load(f){
  if(!f)return;
  if(!f.type.startsWith('image/')||f.size>10e6){$('msg').textContent='Pilih file gambar maksimal 10 MB.';return;}
  const i=new Image();
  i.onload=()=>{img=i;cutImg=null;x=y=0;pos.text=[256,450];pos.emoji=[420,120];$('zoom').value=1;$('save').disabled=false;if($('simpan'))$('simpan').disabled=false;$('video').disabled=!$('audio').files[0];$('msg').textContent='';draw();};
  i.onerror=()=>$('msg').textContent='Gambar tidak bisa dibuka. Coba JPG atau PNG.';
  i.src=URL.createObjectURL(f);
}
$('file').onchange=e=>load(e.target.files[0]);
$('drop').onkeydown=e=>{if(e.key==='Enter')$('file').click();};
$('drop').ondragover=e=>{e.preventDefault();$('drop').classList.add('over');};
$('drop').ondragleave=()=>$('drop').classList.remove('over');
$('drop').ondrop=e=>{e.preventDefault();$('drop').classList.remove('over');load(e.dataTransfer.files[0]);};
['text','shape','zoom','cut','color','filter','emoji','putar','miring','balik'].forEach(id=>$(id).oninput=draw);
$('audio').onchange=()=>$('video').disabled=!(img&&$('audio').files[0]);

c.onpointerdown=e=>{
  const r=c.getBoundingClientRect(),k=512/r.width,mx=(e.clientX-r.left)*k,my=(e.clientY-r.top)*k;
  const kena=(p,w,h)=>Math.abs(mx-p[0])<w/2&&Math.abs(my-p[1]+h/3)<h/2+10;
  g.font='700 56px Fredoka,sans-serif';const t=$('text').value;
  const a=$('putar').value*Math.PI/180,ux=mx-pos.text[0],uy=my-pos.text[1]+20;
  const diTeks=t&&Math.abs(ux*Math.cos(a)+uy*Math.sin(a))<Math.max(40,Math.min(215,g.measureText(t).width/2))&&Math.abs(uy*Math.cos(a)-ux*Math.sin(a))<45;
  drag=diTeks?'text':$('emoji').value&&kena(pos.emoji,130,110)?'emoji':null;
  last=e;c.setPointerCapture(e.pointerId);
};
c.onpointerup=c.onpointercancel=()=>last=null;
c.onpointermove=e=>{
  if(!last)return;
  const k=512/c.clientWidth,dx=(e.clientX-last.clientX)*k,dy=(e.clientY-last.clientY)*k;
  if(drag){const q=pos[drag];q[0]=Math.max(0,Math.min(512,q[0]+dx));q[1]=Math.max(40,Math.min(512,q[1]+dy));}
  else{x+=dx;y+=dy;}
  last=e;draw();
};

function download(blob,name){
  const a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download=name;a.click();
}
$('save').onclick=()=>{
  let q=0.95;
  const make=()=>c.toBlob(b=>{
    if(b.type==='image/webp'&&b.size>100000&&q>0.2){q-=0.1;return make();}
    download(b,'mystiker.'+(b.type==='image/webp'?'webp':'png'));
    $('msg').textContent='Stiker diunduh ('+Math.round(b.size/1000)+' KB).';
  },'image/webp',q);
  make();
};

$('video').onclick=async()=>{
  const btn=$('video');btn.disabled=true;$('msg').textContent='Membuat stiker audio...';
  let ac,timer;
  try{
    ac=new AudioContext();
    const buf=await ac.decodeAudioData(await $('audio').files[0].arrayBuffer());
    const v=document.createElement('canvas');v.width=v.height=512;
    const vg=v.getContext('2d');
    const paint=()=>{vg.fillStyle='#fff';vg.fillRect(0,0,512,512);vg.drawImage(c,0,0);};
    paint();timer=setInterval(paint,100);
    const out=ac.createMediaStreamDestination(),src=ac.createBufferSource();
    src.buffer=buf;src.connect(out);
    const type=['video/mp4;codecs="avc1.42E01E,mp4a.40.2"','video/mp4','video/webm'].find(t=>MediaRecorder.isTypeSupported(t));
    const rec=new MediaRecorder(new MediaStream([...v.captureStream(30).getTracks(),...out.stream.getTracks()]),{mimeType:type});
    const parts=[];rec.ondataavailable=e=>parts.push(e.data);
    const done=new Promise(ok=>rec.onstop=ok);
    rec.start();src.start();
    await new Promise(ok=>setTimeout(ok,Math.min(5,buf.duration)*1000));
    rec.stop();await done;
    const ext=type.includes('mp4')?'mp4':'webm';
    download(new Blob(parts,{type}),'mystiker-audio.'+ext);
    $('msg').textContent='Stiker audio diunduh. Di WhatsApp: Buat stiker, pilih file ini, lalu aktifkan suara aslinya.';
  }catch(e){$('msg').textContent='Video gagal dibuat. Coba file MP3 lain atau pakai Chrome terbaru.';}
  clearInterval(timer);if(ac)ac.close();btn.disabled=false;
};
const go=id=>$(id).scrollIntoView({behavior:'smooth'});
const set=(id,v)=>()=>{if(id==='cut')$(id).checked=v;else $(id).value=v;draw();go('buat');};
const M={
Fitur:{Gambar:[['✂️','Hapus latar polos','Untuk latar satu warna',set('cut',true)],['🖍️','Garis tepi ungu','Bingkai warna di sekeliling',set('color','#7b3fe4')],['⭕','Stiker bulat','Potongan lingkaran',set('shape','256')]],
Hiasan:[['😎','Tempel emoji','Biar makin ekspresif',set('emoji','😎')],['🎞️','Hitam putih','Filter bergaya lawas',set('filter','grayscale(1)')]],
Video:[['🔊','Stiker bersuara','Pilih audio untuk fotomu',()=>{go('buat');$('audio').click();}]]},
Solusi:{'Sehari-hari':[['👋','Sapaan pagi','“Selamat pagi!”',set('text','Selamat pagi!')],['🙏','Terima kasih','“Makasih ya!”',set('text','Makasih ya!')],['🛵','Di jalan','“OTW nih”',set('text','OTW nih')]],
'Acara dan usaha':[['🎂','Ulang tahun','“Selamat ultah!”',set('text','Selamat ultah!')],['🎓','Ujian','“Semangat ujian!”',set('text','Semangat ujian!')],['🛍️','Toko online','“Pesanan siap!”',set('text','Pesanan siap!')]]},
Panduan:{Bantuan:[['📘','Cara pakai','Langkah demi langkah',()=>go('cara')],['✨','Fitur unik','Kenali fiturnya',()=>go('fitur')],['❓','Tanya jawab','Pertanyaan umum',()=>go('tanya')]]}};
const mega=$('mega');let open=null;
function close(){mega.hidden=true;if(open)open.setAttribute('aria-expanded','false');open=null;}
for(const name in M){
  const b=document.createElement('button');b.className='link';b.textContent=name+' ▾';$('menus').append(b);
  b.onclick=()=>{
    const same=open===b;close();if(same)return;
    open=b;b.setAttribute('aria-expanded','true');mega.hidden=false;mega.innerHTML='';
    for(const head in M[name]){
      const col=document.createElement('div');col.innerHTML='<h3>'+head+'</h3>';mega.append(col);
      for(const [icon,title,desc,act] of M[name][head]){
        const it=document.createElement('button');it.className='item';
        it.innerHTML='<i>'+icon+'</i><span><b>'+title+'</b><small>'+desc+'</small></span>';
        it.onclick=()=>{close();act();};col.append(it);
      }
    }
  };
}
document.addEventListener('click',e=>{if(!e.target.closest('nav'))close();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')close();});
$('mulai').onclick=()=>{close();go('buat');};
draw();document.fonts.ready.then(draw);
if($('simpan'))$('simpan').onclick=async()=>{
  const btn=$('simpan');btn.disabled=true;
  let q=.95,b;
  do{b=await new Promise(ok=>c.toBlob(ok,'image/webp',q));q-=.1;}while(b.size>100000&&q>.2);
  const f=new FormData();
  f.append('image',b,'stiker.'+(b.type==='image/webp'?'webp':'png'));
  f.append('title',$('text').value||'Stiker saya');
  const meta=n=>document.querySelector('meta[name='+n+']').content;
  const r=await fetch(meta('simpan-url'),{method:'POST',body:f,headers:{'X-CSRF-TOKEN':meta('csrf'),Accept:'application/json'}});
  $('msg').textContent=r.ok?'Tersimpan di Stiker Saya.':'Gagal menyimpan. Muat ulang halaman, lalu coba lagi.';
  btn.disabled=false;
};
</script>
</body>
</html>
@endverbatim
