// ── INIT ──────────────────────────────────────────────────
var TOKEN = localStorage.getItem('adminToken') || new URLSearchParams(location.search).get('token') || '';
var SETTINGS = {};

window.onload = function() {
  TOKEN = localStorage.getItem('adminToken') || new URLSearchParams(location.search).get('token') || '';
  if (!TOKEN) { window.location.href = 'login.php'; return; }
  localStorage.setItem('adminToken', TOKEN);
  // Verify token
  fetch('api/auth.php?action=check&token=' + TOKEN).then(r=>r.json()).then(d=>{
    if (!d.valid) { window.location.href = 'login.php'; return; }
    loadSettings(); loadStats(); startClock(); loadNotifications();
  }).catch(()=>{ window.location.href = 'login.php'; });
};

// ── HELPERS ───────────────────────────────────────────────
function api(url, options) {
  var headers = Object.assign({'Content-Type':'application/json','X-Token':TOKEN}, (options||{}).headers||{});
  return fetch(url, Object.assign({headers:headers}, options||{})).then(r=>r.json());
}
function esc(s){ var d=document.createElement('div'); d.textContent=s||''; return d.innerHTML; }
function toast(msg, type) {
  var t=document.getElementById('toast');
  t.className = 'show ' + (type||'');
  document.getElementById('toast-msg').textContent = msg;
  document.getElementById('toast-icon').className = type==='success'?'fa-solid fa-circle-check':'fa-solid fa-circle-exclamation';
  setTimeout(()=>t.className='', 3000);
}
function toEmbedURL(url) {
  var m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/);
  return m ? 'https://www.youtube.com/embed/'+m[1] : url;
}
function shade(hex, pct) {
  var n=parseInt(hex.slice(1),16), amt=Math.round(2.55*pct);
  var r=Math.min(255,Math.max(0,(n>>16)+amt)), g=Math.min(255,Math.max(0,((n>>8)&255)+amt)), b=Math.min(255,Math.max(0,(n&255)+amt));
  return '#'+[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('');
}

// ── SIDEBAR ───────────────────────────────────────────────
function toggleSidebar() {
  var sb=document.getElementById('sidebar'), ov=document.getElementById('sidebarOverlay');
  var open=sb.classList.toggle('open');
  if(ov){ ov.style.display=open?'block':'none'; ov.className=open?'open':''; }
}
function closeSidebar() {
  var sb=document.getElementById('sidebar'), ov=document.getElementById('sidebarOverlay');
  if(sb)sb.classList.remove('open');
  if(ov){ov.style.display='none';ov.className='';}
}

// ── CLOCK ─────────────────────────────────────────────────
function startClock() {
  function tick(){
    var now=new Date(), h=now.getHours();
    var greet=h<12?'Good morning':h<17?'Good afternoon':'Good evening';
    var el=document.getElementById('adminGreeting'); if(el)el.textContent=greet+', Admin! 👋';
    var cl=document.getElementById('adminClock'); if(cl)cl.textContent=now.toLocaleDateString('en-GB',{weekday:'long',day:'numeric',month:'long',year:'numeric'})+' • '+now.toLocaleTimeString();
  }
  tick(); setInterval(tick,1000);
}

// ── NAV ───────────────────────────────────────────────────
var TITLES={dashboard:'Dashboard',settings:'General Settings',theme:'Theme Templates',carousel:'Hero Carousel',homepage:'Homepage Content',news:'News Manager',events:'Events Manager',gallery:'Photo Gallery',videos:'Video Links',adverts:'Advert Banners',links:'Quick Links',admissions:'Student Admissions','about-content':'Aim / Vision / Methodology',academics:'Academic Levels',team:'Our Team','staff-apps':'Staff Applications',enquiries:'Contact Enquiries',documents:'School Documents',activity:'Activity Logs'};
function nav(name) {
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  var sec=document.getElementById('sec-'+name); if(sec)sec.classList.add('active');
  document.querySelectorAll('.nav-item').forEach(n=>{if(n.getAttribute('onclick')&&n.getAttribute('onclick').includes("'"+name+"'"))n.classList.add('active');});
  document.getElementById('pageTitle').textContent=TITLES[name]||name;
  if(name==='news')loadNews();
  if(name==='events')loadEvents();
  if(name==='gallery')loadGallery();
  if(name==='videos')loadVideos();
  if(name==='adverts')loadAdverts();
  if(name==='links')loadLinks();
  if(name==='admissions')loadAdmissions();
  if(name==='staff-apps')loadStaffApps();
  if(name==='about-content')loadAVM('aim');
  if(name==='academics')loadAcadLevels();
  if(name==='team')loadTeam();
  if(name==='carousel')loadSlides();
  if(name==='settings')fillSettings();
  if(name==='theme')fillTheme();
  if(name==='homepage')loadHP('hero');
  if(name==='documents')loadDocs();
  if(name==='enquiries')loadEnquiries();
  if(name==='activity')loadActLogs();
}
function refreshAdmin() { loadSettings(); loadStats(); loadNotifications(); toast('Refreshed!','success'); }
function logout() { fetch('api/auth.php',{method:'POST',body:'action=logout&token='+TOKEN,headers:{'Content-Type':'application/x-www-form-urlencoded'}}).finally(()=>{localStorage.removeItem('adminToken');window.location.href='login.php';}); }

// ── NOTIFICATIONS ─────────────────────────────────────────
function toggleNotif() { var p=document.getElementById('notifPanel'); p.style.display=p.style.display==='none'?'block':'none'; if(p.style.display==='block')loadNotifications(); }
function loadNotifications() {
  api('api/stats.php').then(r=>{
    if(!r.success)return;
    var badge=document.getElementById('notifBadge');
    var total=r.totalPending||0;
    badge.style.display=total>0?'inline-flex':'none';
    badge.textContent=total;
    document.getElementById('notifContent').innerHTML=total===0?'<p style="color:var(--muted)">No pending applications.</p>':
      '<p style="margin-bottom:8px;"><i class="fa-solid fa-file-lines" style="color:var(--primary);margin-right:6px;"></i><strong>'+r.pendingAdmissions+'</strong> pending admissions</p>'+
      '<p><i class="fa-solid fa-briefcase" style="color:var(--primary);margin-right:6px;"></i><strong>'+r.pendingStaff+'</strong> pending staff apps</p>';
  });
}

// ── SETTINGS ──────────────────────────────────────────────
function loadSettings() {
  api('api/settings.php').then(r=>{
    if(!r.success)return;
    SETTINGS=r.data;
    var nm=r.data.SchoolName||'School Admin';
    var el=document.getElementById('sbName'); if(el)el.textContent=nm;
    var sb=document.getElementById('schoolBadge'); if(sb)sb.textContent=r.data.SchoolName||'School';
    document.title=(r.data.SchoolName||'School')+' — Admin';
    if(r.data.LogoURL){var wrap=document.getElementById('sbLogoWrap');if(wrap)wrap.innerHTML='<img class="sb-logo" src="'+r.data.LogoURL+'" onerror="this.parentElement.innerHTML=\'<i class=fa-solid fa-school style=font-size:18px></i>\'">';}
    if(r.data.PrimaryColor){document.documentElement.style.setProperty('--primary',r.data.PrimaryColor);document.documentElement.style.setProperty('--pd',shade(r.data.PrimaryColor,-15));}
    if(r.data.SecondaryColor)document.documentElement.style.setProperty('--secondary',r.data.SecondaryColor);
  });
}
function fillSettings() {
  document.getElementById('s-name').value=SETTINGS.SchoolName||'';
  document.getElementById('s-phone').value=SETTINGS.Phone||'';
  document.getElementById('s-email').value=SETTINGS.Email||'';
  document.getElementById('s-addr').value=SETTINGS.Address||'';
  document.getElementById('s-footer').value=SETTINGS.FooterText||'';
  document.getElementById('s-logo').value=SETTINGS.LogoURL||'';
  document.getElementById('s-fb').value=SETTINGS.FacebookURL||'';
  document.getElementById('s-tw').value=SETTINGS.TwitterURL||'';
  document.getElementById('s-ig').value=SETTINGS.InstagramURL||'';
  document.getElementById('s-yt').value=SETTINGS.YouTubeURL||'';
  document.getElementById('s-admform').value=SETTINGS.AdmissionFormURL||'';
  if(SETTINGS.LogoURL)document.getElementById('logo-prev').innerHTML='<img class="photo-thumb" src="'+SETTINGS.LogoURL+'">';
}
function saveSettings() {
  var logoFile=document.getElementById('logo-file').files[0];
  var go=function(logoURL){
    var pass=document.getElementById('s-pass').value;
    var data={SchoolName:document.getElementById('s-name').value,LogoURL:logoURL,PrimaryColor:SETTINGS.PrimaryColor||'#1a73e8',SecondaryColor:SETTINGS.SecondaryColor||'#0d47a1',Phone:document.getElementById('s-phone').value,Email:document.getElementById('s-email').value,Address:document.getElementById('s-addr').value,FooterText:document.getElementById('s-footer').value,AdminPassword:pass||SETTINGS.AdminPassword||'admin123',FacebookURL:document.getElementById('s-fb').value,TwitterURL:document.getElementById('s-tw').value,InstagramURL:document.getElementById('s-ig').value,YouTubeURL:document.getElementById('s-yt').value,AdmissionFormURL:document.getElementById('s-admform').value};
    api('api/settings.php',{method:'POST',body:JSON.stringify(data)}).then(r=>{if(r.success){toast('Settings saved!','success');loadSettings();}else toast('Error: '+r.error,'error');});
  };
  if(logoFile)uploadFileThen(logoFile,'images',go); else go(document.getElementById('s-logo').value.trim()||SETTINGS.LogoURL||'');
}

// ── THEME ─────────────────────────────────────────────────
var PRESETS=[{name:'Classic Blue',p:'#1a73e8',s:'#0d47a1'},{name:'Forest Green',p:'#2e7d32',s:'#1b5e20'},{name:'Royal Purple',p:'#6a1b9a',s:'#4a148c'},{name:'Warm Gold',p:'#f57f17',s:'#e65100'},{name:'Ocean Teal',p:'#00695c',s:'#004d40'},{name:'Crimson',p:'#c62828',s:'#b71c1c'},{name:'Midnight',p:'#283593',s:'#1a237e'},{name:'Sunrise',p:'#e64a19',s:'#bf360c'}];
function fillTheme() {
  document.getElementById('t-primary').value=SETTINGS.PrimaryColor||'#1a73e8';
  document.getElementById('t-primary-hex').value=SETTINGS.PrimaryColor||'#1a73e8';
  document.getElementById('t-secondary').value=SETTINGS.SecondaryColor||'#0d47a1';
  document.getElementById('t-secondary-hex').value=SETTINGS.SecondaryColor||'#0d47a1';
  document.getElementById('themePresets').innerHTML=PRESETS.map((t,i)=>'<div class="preset-card" id="pc'+i+'" style="background:linear-gradient(135deg,'+t.p+','+t.s+')" onclick="applyPreset('+i+')"><i class="fa-solid fa-school" style="color:rgba(255,255,255,.7);font-size:20px"></i><div class="preset-name">'+t.name+'</div></div>').join('');
  document.getElementById('t-pattern').value=SETTINGS.BackgroundPattern||'';
  prevTheme();
}
function applyPreset(i){var t=PRESETS[i];document.getElementById('t-primary').value=t.p;document.getElementById('t-primary-hex').value=t.p;document.getElementById('t-secondary').value=t.s;document.getElementById('t-secondary-hex').value=t.s;prevTheme();document.querySelectorAll('.preset-card').forEach((c,j)=>c.classList.toggle('active',j===i));}
function prevTheme(){var p=document.getElementById('t-primary').value,s=document.getElementById('t-secondary').value;document.getElementById('theme-preview').style.background=p;document.getElementById('prev-btn').style.background=s;document.getElementById('t-primary-hex').value=p;document.getElementById('t-secondary-hex').value=s;}
function syncColor(w){var hex=document.getElementById('t-'+w+'-hex').value;if(/^#[0-9A-Fa-f]{6}$/.test(hex)){document.getElementById('t-'+w).value=hex;prevTheme();}}
function saveTheme(){var data=Object.assign({},SETTINGS,{PrimaryColor:document.getElementById('t-primary').value,SecondaryColor:document.getElementById('t-secondary').value,BackgroundPattern:document.getElementById('t-pattern').value});api('api/settings.php',{method:'POST',body:JSON.stringify(data)}).then(r=>{if(r.success){toast('Theme applied!','success');if(window.applyPattern)applyPattern(data.BackgroundPattern);loadSettings();}else toast('Error: '+r.error,'error');});}

// ── STATS + CHARTS ────────────────────────────────────────
var _barChart,_donutChart;
function loadStats() {
  api('api/stats.php').then(r=>{
    if(!r.success)return;
    ['news','events','gallery','videos','adverts','admissions','visits','team','staffApps'].forEach(k=>{var el=document.getElementById('st-'+k);if(el)el.textContent=r[k]!==undefined?r[k]:'—';});
    var labels=['News','Events','Gallery','Videos','Adverts','Admissions','Team','Staff Apps','Documents'];
    var vals=[r.news,r.events,r.gallery,r.videos,r.adverts,r.admissions,r.team,r.staffApps,r.documents||0];
    var colors=['#1a73e8','#0d47a1','#43a047','#e53935','#fb8c00','#8e24aa','#00897b','#3949ab','#f4511e'];
    if(_barChart)_barChart.destroy();
    var bctx=document.getElementById('analyticsChart'); if(!bctx)return;
    _barChart=new Chart(bctx,{type:'line',data:{labels:labels,datasets:[{data:vals,borderColor:colors[0],backgroundColor:'rgba(26,115,232,0.1)',tension:0.3,fill:true,borderWidth:2}]},options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{stepSize:1}}},animation:{duration:800}}});
    var nonZero=labels.map((l,i)=>({l,v:vals[i],c:colors[i]})).filter(x=>x.v>0);
    if(_donutChart)_donutChart.destroy();
    var dctx=document.getElementById('donutChart'); if(!dctx)return;
    _donutChart=new Chart(dctx,{type:'doughnut',data:{labels:nonZero.map(x=>x.l),datasets:[{data:nonZero.map(x=>x.v),backgroundColor:nonZero.map(x=>x.c),borderWidth:2}]},options:{plugins:{legend:{position:'bottom',labels:{font:{size:11},boxWidth:12}}},animation:{duration:800}}});
  });
}

// ── FILE UPLOAD HELPER ────────────────────────────────────
function uploadFileThen(file, folderType, callback) {
  var reader=new FileReader();
  reader.onload=function(e){
    var b64=e.target.result.split(',')[1];
    fetch('api/upload.php?folderType='+folderType,{method:'POST',headers:{'Content-Type':'application/json','X-Token':TOKEN},body:JSON.stringify({base64Data:b64,filename:file.name,folderType:folderType})})
    .then(r=>r.json()).then(res=>{if(res.success)callback(res.url);else{toast('Upload failed: '+(res.error||''),'error');callback('');}});
  };
  reader.readAsDataURL(file);
}
function previewSingle(input, prevId) {
  var file=input.files[0]; if(!file)return;
  var r=new FileReader(); r.onload=e=>{var el=document.getElementById(prevId);if(el)el.innerHTML='<img class="photo-thumb" src="'+e.target.result+'">';};
  r.readAsDataURL(file);
}

// ── SLIDES ────────────────────────────────────────────────
function loadSlides(){api('api/slides.php').then(r=>{var el=document.getElementById('slideList');if(!r.success||!r.data.length){el.innerHTML='<p style="color:var(--muted)">No slides yet.</p>';return;}el.innerHTML=r.data.map(s=>'<div class="slide-item"><img src="'+(s.imageURL||'https://via.placeholder.com/80x50?text=No+Image')+'" onerror="this.src=\'https://via.placeholder.com/80x50\'"><div class="slide-info"><div class="slide-title">'+esc(s.title)+'</div><div class="slide-sub">'+esc(s.subtitle||'')+'</div></div><button class="btn btn-danger btn-sm" onclick="delSlide(\''+s.id+'\')"><i class="fa-solid fa-trash"></i></button></div>').join('');});}
function addSlide(){var title=document.getElementById('sl-title').value.trim(),sub=document.getElementById('sl-sub').value.trim(),url=document.getElementById('sl-url').value.trim(),file=document.getElementById('sl-file').files[0];if(!title){toast('Title required','error');return;}var go=function(imgURL){api('api/slides.php',{method:'POST',body:JSON.stringify({action:'add',title:title,subtitle:sub,imageURL:imgURL})}).then(r=>{if(r.success){toast('Slide added!','success');loadSlides();['sl-title','sl-sub','sl-url'].forEach(id=>document.getElementById(id).value='');document.getElementById('sl-prev').innerHTML='';}else toast('Error: '+r.error,'error');});};if(file)uploadFileThen(file,'images',go);else go(url);}
function delSlide(id){if(!confirm('Delete slide?'))return;api('api/slides.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadSlides();}});}

// ── HOMEPAGE ──────────────────────────────────────────────
function loadHP(sec){document.getElementById('hp-sec').value=sec;document.getElementById('hp-sec-name').textContent=sec;api('api/homepage.php').then(r=>{var s=(r.data&&r.data[sec])||{};document.getElementById('hp-title').value=s.title||'';document.getElementById('hp-desc').value=s.description||'';document.getElementById('hp-img').value=s.imageURL||'';document.getElementById('hp-img-prev').innerHTML=s.imageURL?'<img class="photo-thumb" src="'+s.imageURL+'">':'';})}
function saveHP(){var sec=document.getElementById('hp-sec').value,title=document.getElementById('hp-title').value,desc=document.getElementById('hp-desc').value,url=document.getElementById('hp-img').value,file=document.getElementById('hp-file').files[0];var go=function(imgURL){api('api/homepage.php',{method:'POST',body:JSON.stringify({section:sec,title:title,description:desc,imageURL:imgURL})}).then(r=>{if(r.success)toast('Section saved!','success');else toast('Error: '+r.error,'error');});};if(file)uploadFileThen(file,'images',go);else go(url);}

// ── NEWS ──────────────────────────────────────────────────
function loadNews(){api('api/news.php?admin=1').then(r=>{var tb=document.getElementById('newsList');if(!r.success||!r.data.length){tb.innerHTML='<tr><td colspan="4" style="text-align:center;color:var(--muted)">No news yet.</td></tr>';return;}tb.innerHTML=r.data.map(n=>'<tr><td>'+(n.imageURL?'<img class="td-img" src="'+n.imageURL+'" onerror="this.style.display=\'none\'">':'<div class="td-img" style="display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-image" style="color:#ddd"></i></div>')+'</td><td><strong>'+esc(n.title)+'</strong></td><td style="font-size:12px;color:var(--muted)">'+n.date+'</td><td class="td-actions"><button class="btn btn-ghost btn-sm" onclick=\'editNews('+JSON.stringify(n)+')\' ><i class="fa-solid fa-pen-to-square"></i></button><button class="btn btn-danger btn-sm" onclick="delNews(\''+n.id+'\')"><i class="fa-solid fa-trash"></i></button></td></tr>').join('');})}
function saveNews(){var id=document.getElementById('news-id').value,title=document.getElementById('news-title').value.trim(),body=document.getElementById('news-body').value.trim(),url=document.getElementById('news-img').value.trim(),file=document.getElementById('news-file').files[0];if(!title||!body){toast('Headline and content required','error');return;}var go=function(imgURL){var payload=id?{action:'update',id:id,title:title,content:body,imageURL:imgURL}:{action:'add',title:title,content:body,imageURL:imgURL};api('api/news.php',{method:'POST',body:JSON.stringify(payload)}).then(r=>{if(r.success){toast(id?'Updated!':'Published!','success');clearNews();loadNews();}else toast('Error: '+r.error,'error');});};if(file)uploadFileThen(file,'images',go);else go(url);}
function editNews(n){document.getElementById('news-id').value=n.id;document.getElementById('news-title').value=n.title;document.getElementById('news-body').value=n.content;document.getElementById('news-img').value=n.imageURL||'';document.getElementById('news-img-prev').innerHTML=n.imageURL?'<img class="photo-thumb" src="'+n.imageURL+'">':'';document.getElementById('news-form-title').textContent='Edit Article';window.scrollTo(0,0);}
function clearNews(){['news-id','news-title','news-body','news-img'].forEach(id=>document.getElementById(id).value='');document.getElementById('news-img-prev').innerHTML='';document.getElementById('news-form-title').textContent='Add News Article';}
function delNews(id){if(!confirm('Delete article?'))return;api('api/news.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadNews();}});}

// ── EVENTS ────────────────────────────────────────────────
function loadEvents(){api('api/events.php?admin=1').then(r=>{var tb=document.getElementById('eventList');if(!r.success||!r.data.length){tb.innerHTML='<tr><td colspan="3" style="text-align:center;color:var(--muted)">No events.</td></tr>';return;}tb.innerHTML=r.data.map(e=>'<tr><td><strong>'+esc(e.name)+'</strong><br><small style="color:var(--muted)">'+esc(e.description||'')+'</small></td><td style="font-size:12px">'+e.date+'</td><td class="td-actions"><button class="btn btn-ghost btn-sm" onclick=\'editEvent('+JSON.stringify(e)+')\' ><i class="fa-solid fa-pen-to-square"></i></button><button class="btn btn-danger btn-sm" onclick="delEvent(\''+e.id+'\')"><i class="fa-solid fa-trash"></i></button></td></tr>').join('');})}
function saveEvent(){var id=document.getElementById('ev-id').value,name=document.getElementById('ev-name').value.trim(),date=document.getElementById('ev-date').value,desc=document.getElementById('ev-desc').value.trim();if(!name||!date){toast('Name and date required','error');return;}var payload=id?{action:'update',id:id,name:name,date:date,description:desc}:{action:'add',name:name,date:date,description:desc};api('api/events.php',{method:'POST',body:JSON.stringify(payload)}).then(r=>{if(r.success){toast(id?'Updated!':'Event saved!','success');clearEvent();loadEvents();}else toast('Error: '+r.error,'error');});}
function editEvent(e){document.getElementById('ev-id').value=e.id;document.getElementById('ev-name').value=e.name;document.getElementById('ev-date').value=e.date;document.getElementById('ev-desc').value=e.description||'';document.getElementById('ev-form-title').textContent='Edit Event';window.scrollTo(0,0);}
function clearEvent(){['ev-id','ev-name','ev-date','ev-desc'].forEach(id=>document.getElementById(id).value='');document.getElementById('ev-form-title').textContent='Add Event';}
function delEvent(id){if(!confirm('Delete event?'))return;api('api/events.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadEvents();}});}

// ── GALLERY ───────────────────────────────────────────────
function previewGalleryFiles(input){var strip=document.getElementById('gal-preview');strip.innerHTML='';Array.from(input.files).forEach(f=>{var r=new FileReader();r.onload=e=>{var img=document.createElement('img');img.className='photo-thumb';img.src=e.target.result;strip.appendChild(img);};r.readAsDataURL(f);});}
function uploadGallery(){var files=Array.from(document.getElementById('gal-files').files),caption=document.getElementById('gal-caption').value.trim();if(!files.length){toast('Please select photos','error');return;}var prog=document.getElementById('gal-progress'),bar=document.getElementById('gal-bar'),status=document.getElementById('gal-status');prog.style.display='block';var done=0;files.forEach(function(file){var r=new FileReader();r.onload=function(ev){var b64=ev.target.result.split(',')[1];fetch('api/upload.php?folderType=images',{method:'POST',headers:{'Content-Type':'application/json','X-Token':TOKEN},body:JSON.stringify({base64Data:b64,filename:file.name,folderType:'images'})}).then(r=>r.json()).then(function(res){if(res.success){api('api/gallery.php',{method:'POST',body:JSON.stringify({action:'add',title:caption||file.name,imageURL:res.url})}).then(function(r2){if(r2.success){done++;bar.style.width=Math.round(done/files.length*100)+'%';status.textContent='Uploaded '+done+' of '+files.length;if(done===files.length){toast('All photos uploaded!','success');loadGallery();prog.style.display='none';document.getElementById('gal-preview').innerHTML='';}}})}else toast('Upload failed','error');});};r.readAsDataURL(file);});}
function loadGallery(){api('api/gallery.php').then(r=>{var grid=document.getElementById('galGrid');if(!r.success||!r.data.length){grid.innerHTML='<p style="color:var(--muted)">No photos yet.</p>';return;}grid.innerHTML=r.data.map(g=>'<div class="gal-item"><img src="'+g.imageURL+'" onerror="this.src=\'https://via.placeholder.com/140\'"><button class="gal-del" onclick="delGalPhoto(\''+g.id+'\')"><i class="fa-solid fa-trash"></i></button><div class="gal-caption">'+esc(g.title||'')+'</div></div>').join('');})}
function delGalPhoto(id){if(!confirm('Delete photo?'))return;api('api/gallery.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadGallery();}});}

// ── VIDEOS ────────────────────────────────────────────────
function loadVideos(){api('api/videos.php').then(r=>{var grid=document.getElementById('vidGrid');if(!r.success||!r.data.length){grid.innerHTML='<p style="color:var(--muted)">No videos yet.</p>';return;}grid.innerHTML=r.data.map(v=>'<div><div class="vid-card"><iframe src="'+toEmbedURL(v.url)+'" allowfullscreen allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture"></iframe><button class="vid-del" onclick="delVideo(\''+v.id+'\')"><i class="fa-solid fa-trash"></i> Delete</button></div><p style="font-size:12px;font-weight:600;margin-top:6px;">'+esc(v.title)+'</p></div>').join('');})}
function addVideo(){var title=document.getElementById('vid-title').value.trim(),url=document.getElementById('vid-url').value.trim();if(!title||!url){toast('Title and URL required','error');return;}api('api/videos.php',{method:'POST',body:JSON.stringify({action:'add',title:title,url:url})}).then(r=>{if(r.success){toast('Video added!','success');document.getElementById('vid-title').value='';document.getElementById('vid-url').value='';loadVideos();}else toast('Error: '+r.error,'error');});}
function delVideo(id){if(!confirm('Delete video?'))return;api('api/videos.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadVideos();}});}

// ── ADVERTS ───────────────────────────────────────────────
function loadAdverts(){api('api/adverts.php?admin=1').then(r=>{var grid=document.getElementById('advGrid');if(!r.success||!r.data.length){grid.innerHTML='<p style="color:var(--muted)">No adverts yet.</p>';return;}grid.innerHTML=r.data.map(a=>'<div class="adv-card"><img src="'+(a.imageURL||'https://via.placeholder.com/200x110?text=Advert')+'" onerror="this.src=\'https://via.placeholder.com/200x110\'"><div class="adv-body"><div class="adv-title">'+esc(a.title)+'</div><div class="adv-actions"><button class="btn btn-sm '+(a.active?'btn-success':'btn-outline')+'" onclick="toggleAdv(\''+a.id+'\','+(a.active?'false':'true')+')">'+(a.active?'Active':'Inactive')+'</button><button class="btn btn-danger btn-sm" onclick="delAdv(\''+a.id+'\')"><i class="fa-solid fa-trash"></i></button></div></div></div>').join('');})}
function addAdvert(){var title=document.getElementById('adv-title').value.trim(),link=document.getElementById('adv-link').value.trim(),url=document.getElementById('adv-img').value.trim(),file=document.getElementById('adv-file').files[0];if(!title){toast('Title required','error');return;}var go=function(imgURL){api('api/adverts.php',{method:'POST',body:JSON.stringify({action:'add',title:title,imageURL:imgURL,linkURL:link})}).then(r=>{if(r.success){toast('Advert added!','success');loadAdverts();}else toast('Error: '+r.error,'error');});};if(file)uploadFileThen(file,'images',go);else go(url);}
function toggleAdv(id,active){api('api/adverts.php',{method:'POST',body:JSON.stringify({action:'toggle',id:id,active:active})}).then(r=>{if(r.success)loadAdverts();});}
function delAdv(id){if(!confirm('Delete advert?'))return;api('api/adverts.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadAdverts();}});}

// ── LINKS ─────────────────────────────────────────────────
function loadLinks(){api('api/links.php').then(r=>{var el=document.getElementById('linkList');if(!r.success||!r.data.length){el.innerHTML='<p style="color:var(--muted)">No links yet.</p>';return;}el.innerHTML=r.data.map(l=>'<div style="background:var(--bg);border-radius:10px;padding:12px 14px;border:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;gap:10px;"><div style="display:flex;align-items:center;gap:10px;"><span style="font-size:20px;">'+l.icon+'</span><div><div style="font-size:13px;font-weight:700;">'+esc(l.name)+'</div><div style="font-size:11px;color:var(--muted);">'+esc(l.url)+'</div></div></div><button class="btn btn-danger btn-sm" onclick="delLink(\''+l.id+'\')"><i class="fa-solid fa-trash"></i></button></div>').join('');})}
function addLink(){var name=document.getElementById('lnk-name').value.trim(),url=document.getElementById('lnk-url').value.trim(),icon=document.getElementById('lnk-icon').value.trim()||'🔗';if(!name||!url){toast('Name and URL required','error');return;}api('api/links.php',{method:'POST',body:JSON.stringify({action:'add',name:name,url:url,icon:icon})}).then(r=>{if(r.success){toast('Link added!','success');['lnk-name','lnk-url','lnk-icon'].forEach(id=>document.getElementById(id).value='');loadLinks();}else toast('Error: '+r.error,'error');});}
function delLink(id){if(!confirm('Delete link?'))return;api('api/links.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadLinks();}});}

// ── ABOUT (AVM) ───────────────────────────────────────────
function loadAVM(key){document.getElementById('avm-key').value=key;document.getElementById('avm-key-name').textContent=key;api('api/about.php').then(r=>{var s=(r.data&&r.data[key])||{};document.getElementById('avm-title').value=s.title||'';document.getElementById('avm-content').value=s.content||'';});}
function saveAVM(){var key=document.getElementById('avm-key').value,title=document.getElementById('avm-title').value,content=document.getElementById('avm-content').value;api('api/about.php',{method:'POST',body:JSON.stringify({key:key,title:title,content:content})}).then(r=>{if(r.success)toast('Saved!','success');else toast('Error: '+r.error,'error');});}

// ── ACADEMIC LEVELS ───────────────────────────────────────
function loadAcadLevels(){api('api/academic_levels.php').then(r=>{var tb=document.getElementById('acadList');if(!r.success||!r.data.length){tb.innerHTML='<tr><td colspan="4" style="text-align:center;color:var(--muted)">No levels yet.</td></tr>';return;}tb.innerHTML=r.data.map(a=>'<tr><td>'+(a.imageURL?'<img class="td-img" src="'+a.imageURL+'">':'<div class="td-img" style="display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-graduation-cap" style="color:#ddd"></i></div>')+'</td><td><strong>'+esc(a.name)+'</strong><br><small style="color:var(--muted)">'+esc(a.description||'')+'</small></td><td>'+a.order+'</td><td class="td-actions"><button class="btn btn-ghost btn-sm" onclick=\'editAcad('+JSON.stringify(a)+')\' ><i class="fa-solid fa-pen-to-square"></i></button><button class="btn btn-danger btn-sm" onclick="delAcad(\''+a.id+'\')"><i class="fa-solid fa-trash"></i></button></td></tr>').join('');})}
function saveAcadLevel(){var id=document.getElementById('acad-id').value,name=document.getElementById('acad-name').value.trim(),desc=document.getElementById('acad-desc').value.trim(),url=document.getElementById('acad-img').value.trim(),order=document.getElementById('acad-order').value,file=document.getElementById('acad-file').files[0];if(!name){toast('Name required','error');return;}var go=function(imgURL){api('api/academic_levels.php',{method:'POST',body:JSON.stringify({action:id?'update':'add',id:id||undefined,name:name,description:desc,imageURL:imgURL,order:order||99})}).then(r=>{if(r.success){toast('Saved!','success');clearAcadForm();loadAcadLevels();}else toast('Error: '+r.error,'error');});};if(file)uploadFileThen(file,'images',go);else go(url);}
function editAcad(a){document.getElementById('acad-id').value=a.id;document.getElementById('acad-name').value=a.name;document.getElementById('acad-desc').value=a.description||'';document.getElementById('acad-img').value=a.imageURL||'';document.getElementById('acad-order').value=a.order||'';document.getElementById('acad-form-title').textContent='Edit Academic Level';window.scrollTo(0,0);}
function clearAcadForm(){['acad-id','acad-name','acad-desc','acad-img','acad-order'].forEach(id=>document.getElementById(id).value='');document.getElementById('acad-img-prev').innerHTML='';document.getElementById('acad-form-title').textContent='Add Academic Level';}
function delAcad(id){if(!confirm('Delete level?'))return;api('api/academic_levels.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadAcadLevels();}});}

// ── TEAM ──────────────────────────────────────────────────
function loadTeam(){api('api/team.php').then(r=>{var grid=document.getElementById('teamGrid');if(!r.success||!r.data.length){grid.innerHTML='<p style="color:var(--muted)">No team members yet.</p>';return;}grid.innerHTML=r.data.map(m=>'<div style="background:var(--bg);border-radius:var(--radius);overflow:hidden;border:1px solid var(--border);text-align:center;padding-bottom:14px;"><div style="height:120px;background:linear-gradient(135deg,var(--primary),var(--secondary));display:flex;align-items:center;justify-content:center;">'+(m.photoURL?'<img src="'+m.photoURL+'" style="width:100%;height:100%;object-fit:cover;">':'<i class="fa-solid fa-user" style="font-size:48px;color:rgba(255,255,255,.5)"></i>')+'</div><div style="padding:12px 10px 6px;"><div style="font-size:13px;font-weight:700;">'+esc(m.name)+'</div><div style="font-size:11px;color:var(--muted);">'+esc(m.position||'')+'</div></div><button class="btn btn-danger btn-sm" onclick="delTeamMember(\''+m.id+'\')"><i class="fa-solid fa-trash"></i></button></div>').join('');})}
function addTeamMember(){var name=document.getElementById('tm-name').value.trim(),pos=document.getElementById('tm-pos').value.trim(),url=document.getElementById('tm-img').value.trim(),order=document.getElementById('tm-order').value,file=document.getElementById('tm-file').files[0];if(!name){toast('Name required','error');return;}var go=function(imgURL){api('api/team.php',{method:'POST',body:JSON.stringify({action:'add',name:name,position:pos,photoURL:imgURL,order:order||99})}).then(r=>{if(r.success){toast('Member added!','success');['tm-name','tm-pos','tm-img','tm-order'].forEach(id=>document.getElementById(id).value='');document.getElementById('tm-prev').innerHTML='';loadTeam();}else toast('Error: '+r.error,'error');});};if(file)uploadFileThen(file,'images',go);else go(url);}
function delTeamMember(id){if(!confirm('Remove member?'))return;api('api/team.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadTeam();}});}

// ── ADMISSIONS ────────────────────────────────────────────
function loadAdmissions(){api('api/admissions.php').then(r=>{var tb=document.getElementById('admList');if(!r.success||!r.data.length){tb.innerHTML='<tr><td colspan="7" style="text-align:center;color:var(--muted)">No applications yet.</td></tr>';return;}tb.innerHTML=r.data.map(a=>'<tr><td><strong>'+esc(a.studentName)+'</strong><br><small style="color:var(--muted)">'+esc(a.email||'')+'</small></td><td>'+esc(a.class_||'')+'</td><td>'+esc(a.parentName||'')+'</td><td>'+esc(a.phone||'')+'</td><td style="font-size:11px">'+a.date+'</td><td><span class="pill pill-'+(a.status||'pending').toLowerCase()+'">'+esc(a.status||'Pending')+'</span></td><td><select onchange="updateAdmStatus(\''+a.id+'\',this.value)" style="font-size:11px;padding:3px 6px;border-radius:6px;border:1px solid var(--border);"><option>Pending</option><option>Approved</option><option>Rejected</option><option>Waitlisted</option></select></td></tr>').join('');})}
function updateAdmStatus(id,status){api('api/admissions.php',{method:'POST',body:JSON.stringify({action:'updateStatus',id:id,status:status})}).then(r=>{if(r.success)toast('Status updated!','success');else toast('Error','error');});}

// ── STAFF APPS ────────────────────────────────────────────
function loadStaffApps(){api('api/staff.php').then(r=>{var tb=document.getElementById('staffList');if(!r.success||!r.data.length){tb.innerHTML='<tr><td colspan="9" style="text-align:center;color:var(--muted)">No applications yet.</td></tr>';return;}tb.innerHTML=r.data.map(a=>'<tr><td><strong>'+esc(a.fullName)+'</strong></td><td>'+esc(a.position||'')+'</td><td style="font-size:11px">'+esc(a.email||'')+'</td><td>'+esc(a.phone||'')+'</td><td style="font-size:11px">'+a.date+'</td><td>'+(a.cvURL?'<a href="'+a.cvURL+'" target="_blank" class="btn btn-ghost btn-sm"><i class="fa-solid fa-file-pdf"></i></a>':'—')+'</td><td><span class="pill pill-'+(a.status||'pending').toLowerCase()+'">'+esc(a.status||'Pending')+'</span></td><td><input type="date" id="appt-'+a.id+'" value="'+(a.apptDate||'')+'" style="font-size:11px;padding:3px;border:1px solid var(--border);border-radius:6px;"></td><td><select onchange="updateStaffStatus(\''+a.id+'\',this.value)" style="font-size:11px;padding:3px 6px;border-radius:6px;border:1px solid var(--border);"><option>Pending</option><option>Shortlisted</option><option>Approved</option><option>Rejected</option></select></td></tr>').join('');})}
function updateStaffStatus(id,status){var appt=(document.getElementById('appt-'+id)||{}).value||'';api('api/staff.php',{method:'POST',body:JSON.stringify({action:'updateStatus',id:id,status:status,apptDate:appt})}).then(r=>{if(r.success)toast('Status updated!','success');else toast('Error','error');});}

// ── ENQUIRIES ─────────────────────────────────────────────
function loadEnquiries(){api('api/enquiries.php').then(r=>{var tb=document.getElementById('enqList');if(!r.success||!r.data.length){tb.innerHTML='<tr><td colspan="6" style="text-align:center;color:var(--muted)">No enquiries yet.</td></tr>';return;}tb.innerHTML=r.data.map(a=>'<tr><td><strong>'+esc(a.name)+'</strong></td><td>'+esc(a.email)+'</td><td style="max-width:300px;font-size:12px;white-space:normal;">'+esc(a.message)+'</td><td style="font-size:11px">'+a.date+'</td><td><select onchange="updateEnqStatus(\''+a.id+'\',this.value)" style="font-size:11px;padding:3px 6px;border-radius:6px;border:1px solid var(--border);"><option '+(a.status==='Unread'?'selected':'')+'>Unread</option><option '+(a.status==='Read'?'selected':'')+'>Read</option><option '+(a.status==='Replied'?'selected':'')+'>Replied</option></select></td><td><button class="btn btn-danger btn-sm" onclick="delEnq(\''+a.id+'\')"><i class="fa-solid fa-trash"></i></button></td></tr>').join('');})}
function updateEnqStatus(id,status){api('api/enquiries.php',{method:'POST',body:JSON.stringify({action:'updateStatus',id:id,status:status})}).then(r=>{if(r.success)toast('Status updated!','success');else toast('Error','error');});}
function delEnq(id){if(!confirm('Delete enquiry?'))return;api('api/enquiries.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadEnquiries();}});}

// ── DOCUMENTS ─────────────────────────────────────────────
function loadDocs(){api('api/documents.php?admin=1').then(r=>{var el=document.getElementById('docList');if(!r.success||!r.data.length){el.innerHTML='<p style="color:var(--muted)">No documents yet.</p>';return;}el.innerHTML=r.data.map(d=>'<div class="doc-list-item"><div class="doc-ico"><i class="fa-solid fa-file-pdf"></i></div><div class="doc-info"><div class="doc-name">'+esc(d.title)+'</div><div class="doc-type">'+esc(d.docType)+'</div></div><a href="'+d.fileURL+'" target="_blank" class="btn btn-ghost btn-sm"><i class="fa-solid fa-eye"></i></a><button class="btn btn-danger btn-sm" onclick="delDoc(\''+d.id+'\')"><i class="fa-solid fa-trash"></i></button></div>').join('');})}
function uploadDoc(){var type=document.getElementById('doc-type').value,title=document.getElementById('doc-title').value.trim(),file=document.getElementById('doc-file').files[0];if(!title){toast('Title required','error');return;}if(!file){toast('Please select a file','error');return;}var prog=document.getElementById('doc-progress'),bar=document.getElementById('doc-bar'),status=document.getElementById('doc-status');prog.style.display='block';bar.style.width='20%';status.textContent='Uploading…';var reader=new FileReader();reader.onload=function(e){var b64=e.target.result.split(',')[1];fetch('api/upload.php?folderType=documents',{method:'POST',headers:{'Content-Type':'application/json','X-Token':TOKEN},body:JSON.stringify({base64Data:b64,filename:file.name,folderType:'documents'})}).then(r=>r.json()).then(function(res){if(res.success){bar.style.width='80%';api('api/documents.php',{method:'POST',body:JSON.stringify({action:'save',docType:type,title:title,fileURL:res.url})}).then(function(r2){if(r2.success){bar.style.width='100%';status.textContent='Done!';toast('Document uploaded!','success');loadDocs();setTimeout(()=>prog.style.display='none',1200);}else toast('DB error: '+r2.error,'error');});}else{toast('Upload failed: '+(res.error||''),'error');prog.style.display='none';}});};reader.readAsDataURL(file);}
function delDoc(id){if(!confirm('Delete document?'))return;api('api/documents.php',{method:'POST',body:JSON.stringify({action:'delete',id:id})}).then(r=>{if(r.success){toast('Deleted','success');loadDocs();}});}

// ── ACTIVITY LOG ──────────────────────────────────────────
function loadActLogs(){api('api/activity_log.php?limit=50').then(r=>{var el=document.getElementById('actLogList');if(!r.success||!r.data.length){el.innerHTML='<p style="color:var(--muted)">No activity yet.</p>';return;}el.innerHTML=r.data.map(a=>'<div class="act-item"><div class="act-icon"><i class="fa-solid fa-bolt"></i></div><div class="act-info"><div class="act-action">'+esc(a.action)+'</div><div class="act-time">'+esc(a.time)+'</div></div></div>').join('');})}

// ── CHATBOT ───────────────────────────────────────────────
function toggleChat(){var p=document.getElementById('chatPanel');p.style.display=p.style.display==='none'?'flex':'none';if(p.style.display==='flex'&&!document.querySelector('.c-msg'))addChat('bot','Hi! I\'m your school admin assistant. I can help with managing content, answering questions about sections, or guide you through tasks.');}
function addChat(role,msg){var box=document.getElementById('chatMsgs');var d=document.createElement('div');d.className='c-msg '+role;d.textContent=msg;box.appendChild(d);box.scrollTop=box.scrollHeight;}
function sendChat(){var inp=document.getElementById('chatInput'),msg=inp.value.trim();if(!msg)return;addChat('user',msg);inp.value='';var lower=msg.toLowerCase();var reply='I can help! Try navigating via the sidebar. For News, Events, Gallery, and more, just click the relevant section.';if(lower.includes('news'))reply='Go to News in the sidebar to add or manage articles.';else if(lower.includes('gallery'))reply='Go to Photo Gallery to upload photos.';else if(lower.includes('admi'))reply='Admissions are under Student Admissions in the sidebar.';else if(lower.includes('setting'))reply='Go to General Settings to change school name, logo, colors, and more.';setTimeout(()=>addChat('bot',reply),600);}

// ── BACKGROUND PATTERNS ───────────────────────────────────
function applyPattern(k) {
  var el = document.getElementById('_bgPattern');
  if (!el) { el = document.createElement('style'); el.id = '_bgPattern'; document.head.appendChild(el); }
  var css = '';
  if (k === 'dots') css = 'body::before{content:"";position:fixed;inset:0;z-index:-1;background-image:radial-gradient(rgba(0,0,0,.07) 1.5px,transparent 1.5px);background-size:24px 24px;pointer-events:none;}';
  else if (k === 'grid') css = 'body::before{content:"";position:fixed;inset:0;z-index:-1;background-image:linear-gradient(rgba(0,0,0,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(0,0,0,.06) 1px,transparent 1px);background-size:28px 28px;pointer-events:none;}';
  else if (k === 'diagonal') css = 'body::before{content:"";position:fixed;inset:0;z-index:-1;background-image:repeating-linear-gradient(-45deg,rgba(0,0,0,.05) 0,rgba(0,0,0,.05) 1px,transparent 0,transparent 12px);pointer-events:none;}';
  else if (k === 'doodle') css = 'body::before{content:"";position:fixed;inset:0;z-index:-1;background-image:url("data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath d=\'M54.627 0l.83.83-5.59 5.592-5.584-5.592.83-.83h9.514zM24 24h12v12H24V24zm0-24h12v12H24V0zM0 24h12v12H0V24zm42.41 12.83l.83-.83 5.592 5.592 5.592-5.592.83.83-5.592 5.592 5.592 5.592-.83.83-5.592-5.592-5.592 5.592-.83-.83 5.592-5.592-5.592-5.592zm-8.41 11.17h12v12H34V48zm-24 0h12v12H10V48zM0 48h12v12H0V48zm0-24h12v12H0V24zm24 0h12v12H24V24zM10 0h12v12H10V0z\' fill=\'%23a0abc0\' fill-opacity=\'0.14\' fill-rule=\'evenodd\'/%3E%3C/svg%3E");pointer-events:none;}';
  else css = '';
  el.textContent = css;
}
