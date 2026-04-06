// ── GLOBALS ───────────────────────────────────────────────
var S = {}; // settings
var _slides = [], _carIdx = 0, _carTimer;

// ── BOOT ──────────────────────────────────────────────────
window.onload = function() {
  Promise.all([
    fetch('api/settings.php').then(r=>r.json()),
    fetch('api/slides.php').then(r=>r.json()),
    fetch('api/news.php?limit=3').then(r=>r.json()),
    fetch('api/adverts.php').then(r=>r.json()),
    fetch('api/links.php').then(r=>r.json()),
    fetch('api/stats.php?public=1').then(r=>r.json()).catch(()=>({success:false}))
  ]).then(function(results) {
    var sets=results[0], slides=results[1], news=results[2], adverts=results[3], links=results[4], stats=results[5];
    if(sets.success){ applySettings(sets.data); }
    if(slides.success){ buildCarousel(slides.data||[]); }
    if(news.success){ buildHomeNews(news.data||[]); }
    if(adverts.success){ buildAdverts(adverts.data||[]); }
    if(links.success){ buildQuickLinks(links.data||[]); }
    if(stats.success){ buildStats(stats); }
    // hide loader
    var l=document.getElementById('loader'); if(l){l.classList.add('out');setTimeout(()=>l.style.display='none',600);}
  }).catch(function(){ var l=document.getElementById('loader');if(l){l.classList.add('out');setTimeout(()=>l.style.display='none',600);} });
};

function esc(s){var d=document.createElement('div');d.textContent=s||'';return d.innerHTML;}
function toEmbed(url){var m=url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/);return m?'https://www.youtube.com/embed/'+m[1]:url;}

// ── SETTINGS ──────────────────────────────────────────────
function applySettings(data) {
  S = data;
  var nm = data.SchoolName||'School';
  document.title = nm + ' — Official Website';
  var navNm=document.getElementById('navSchoolName'); if(navNm)navNm.textContent=nm;
  var ftNm=document.getElementById('ftName'); if(ftNm)ftNm.textContent=nm;
  var ftTxt=document.getElementById('ftText'); if(ftTxt)ftTxt.textContent=data.FooterText||('© '+nm+'. All rights reserved.');
  if(data.LogoURL){var w=document.getElementById('navLogoWrap');if(w)w.innerHTML='<img class="brand-logo" src="'+data.LogoURL+'" onerror="this.parentElement.innerHTML=\'<i class=fa-solid fa-school style=font-size:20px></i>\'">';}
  if(data.PrimaryColor){document.documentElement.style.setProperty('--primary',data.PrimaryColor);document.documentElement.style.setProperty('--pd',shade(data.PrimaryColor,-15));}
  if(data.SecondaryColor)document.documentElement.style.setProperty('--secondary',data.SecondaryColor);
  // Download buttons  // Document downloads are fetched separately now
  var dlBtns=document.getElementById('downloadBtns');
  if(dlBtns){
    dlBtns.innerHTML='<span style="color:var(--muted);font-size:13px;">Loading documents...</span>';
    fetch('api/documents.php').then(r=>r.json()).then(r=>{
      if(r.success && r.data.length){
        dlBtns.innerHTML = r.data.map(d=>'<a href="'+d.fileURL+'" target="_blank" class="btn btn-outline" style="border-color:var(--primary);color:var(--primary);border-width:2px;font-weight:700;"><i class="fa-solid fa-download"></i> '+esc(d.title)+' ('+esc(d.docType)+')</a>').join('');
      }else{
        dlBtns.innerHTML = '';
      }
    }).catch(()=>dlBtns.innerHTML='');
  }
  // Contact page & Footer contact
  var cPhone=document.getElementById('cPhone'); if(cPhone)cPhone.textContent=data.Phone||'—';
  var cEmail=document.getElementById('cEmail'); if(cEmail)cEmail.textContent=data.Email||'—';
  var cAddr=document.getElementById('cAddr'); if(cAddr)cAddr.textContent=data.Address||'—';
  if(data.Address){
    var cAddrMap=document.getElementById('cAddrMap'); if(cAddrMap)cAddrMap.textContent=data.Address;
    var mapBox=document.getElementById('mapBox'); if(mapBox)mapBox.innerHTML='<iframe src="https://maps.google.com/maps?q=' + encodeURIComponent(data.Address) + '&output=embed" width="100%" height="100%" frameborder="0" style="border:0;border-radius:16px;" allowfullscreen loading="lazy"></iframe>';
  }
  var ftPhone=document.getElementById('ftPhone'); if(ftPhone)ftPhone.textContent=data.Phone||'—';
  var ftEmail=document.getElementById('ftEmail'); if(ftEmail)ftEmail.textContent=data.Email||'—';
  var ftAddr=document.getElementById('ftAddr'); if(ftAddr)ftAddr.textContent=data.Address||'—';
  // Social links
  var socials=[['FacebookURL','fa-brands fa-facebook-f'],['TwitterURL','fa-brands fa-x-twitter'],['InstagramURL','fa-brands fa-instagram'],['YouTubeURL','fa-brands fa-youtube']];
  var sl='',fs='';
  socials.forEach(function(s){if(data[s[0]]){sl+='<a href="'+data[s[0]]+'" target="_blank" class="social-btn"><i class="'+s[1]+'"></i></a>';fs+='<a href="'+data[s[0]]+'" target="_blank" class="social-btn"><i class="'+s[1]+'"></i></a>';}});
  var socialLinks=document.getElementById('socialLinks'); if(socialLinks)socialLinks.innerHTML=sl;
  var footerSocial=document.getElementById('footerSocial'); if(footerSocial)footerSocial.innerHTML=fs;

  // Patterns
  if(data.BackgroundPattern) applyPattern(data.BackgroundPattern);
}
function shade(hex,pct){var n=parseInt(hex.slice(1),16),amt=Math.round(2.55*pct);var r=Math.min(255,Math.max(0,(n>>16)+amt)),g=Math.min(255,Math.max(0,((n>>8)&255)+amt)),b=Math.min(255,Math.max(0,(n&255)+amt));return '#'+[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('');}

// ── CAROUSEL ──────────────────────────────────────────────
function buildCarousel(slides) {
  _slides = slides.length ? slides : [{title:'Welcome to Our School',subtitle:'Excellence in Education',imageURL:''}];
  var track=document.getElementById('carTrack'), dots=document.getElementById('carDots');
  track.innerHTML=_slides.map(s=>'<div class="slide"><div class="slide-bg" style="background-image:url(\''+s.imageURL+'\')"></div><div class="slide-cnt"><h1>'+esc(s.title)+'</h1>'+(s.subtitle?'<p>'+esc(s.subtitle)+'</p>':'')+'<div class="slide-btns"><a href="#admissions" onclick="showPage(\'admissions\')" class="btn btn-solid"><i class="fa-solid fa-pen-to-square"></i> Apply Now</a><a href="#about" onclick="showPage(\'about\')" class="btn btn-ghost-w"><i class="fa-solid fa-info-circle"></i> Learn More</a></div></div></div>').join('');
  dots.innerHTML=_slides.map((_,i)=>'<div class="dot'+(i===0?' active':'')+'" onclick="carGo('+i+')"></div>').join('');
  carGo(0);
  _carTimer=setInterval(()=>carMove(1),5000);
}
function carMove(dir){carGo((_carIdx+dir+_slides.length)%_slides.length);}
function carGo(idx){
  clearInterval(_carTimer);
  _carIdx=idx;
  var track=document.getElementById('carTrack'); if(track)track.style.transform='translateX(-'+idx*100+'%)';
  document.querySelectorAll('.dot').forEach((d,i)=>d.classList.toggle('active',i===idx));
  _carTimer=setInterval(()=>carMove(1),5000);
}

// ── STATS ─────────────────────────────────────────────────
function buildStats(r) {
  var adm=document.getElementById('pub-admCount'); if(adm)countUp(adm,r.admissions||0);
  var nws=document.getElementById('pub-newsCount'); if(nws)countUp(nws,r.news||0);
  var gal=document.getElementById('pub-gallCount'); if(gal)countUp(gal,r.gallery||0);
  var tm=document.getElementById('pub-teamCount'); if(tm)countUp(tm,r.team||0);
}
function countUp(el,target){var n=0,step=Math.ceil(target/40);var t=setInterval(()=>{n=Math.min(n+step,target);el.textContent=n;if(n>=target)clearInterval(t);},40);}

// ── ADVERTS ───────────────────────────────────────────────
function buildAdverts(adverts) {
  if(!adverts.length)return;
  var bar=document.getElementById('advertBar'),scroll=document.getElementById('advertScroll');
  bar.style.display='block';
  var items=adverts.map(a=>'<div class="adv-item"'+(a.linkURL?' onclick="window.open(\''+a.linkURL+'\',\'_blank\')"':'')+'>'+( a.imageURL?'<img src="'+a.imageURL+'" alt="'+esc(a.title)+'">'  :'' )+'<span>'+esc(a.title)+'</span></div>').join('');
  scroll.innerHTML=items+items; // duplicate for seamless loop
}

// ── QUICK LINKS ───────────────────────────────────────────
function buildQuickLinks(links) {
  var menu=document.getElementById('quickLinksMenu');
  if(!links.length||!menu){document.getElementById('linksDropdown').style.display='none';return;}
  menu.innerHTML=links.map(l=>'<a href="'+l.url+'" target="_blank">'+l.icon+' '+esc(l.name)+'</a>').join('');
}

// ── HOME NEWS ─────────────────────────────────────────────
function buildHomeNews(news) {
  var el=document.getElementById('homeNewsList');
  if(!el)return;
  if(!news.length){el.innerHTML='<p style="color:#666;grid-column:1/-1">No news yet.</p>';return;}
  el.innerHTML=news.slice(0,3).map(n=>newsCard(n)).join('');
}

function newsCard(n){
  return '<div class="news-card" onclick="openNews('+JSON.stringify(n).replace(/"/g,'&quot;')+')">'
    +'<div class="news-img">'+(n.imageURL?'<img src="'+n.imageURL+'" alt="'+esc(n.title)+'" onerror="this.style.display=\'none\'">':'')+'<div class="news-img-ph"><i class="fa-solid fa-newspaper"></i></div></div>'
    +'<div class="news-body"><div class="news-date">'+esc(n.date||'')+'</div><div class="news-title">'+esc(n.title)+'</div><p class="news-excerpt">'+esc((n.content||'').substring(0,120))+'…</p></div></div>';
}
function openNews(n){
  var m=document.getElementById('newsModal');
  var img=document.getElementById('nm-img');
  if(n.imageURL){img.src=n.imageURL;img.style.display='block';}else img.style.display='none';
  document.getElementById('nm-title').textContent=n.title;
  document.getElementById('nm-date').textContent=n.date||'';
  document.getElementById('nm-body').textContent=n.content||'';
  m.style.display='flex';
}

// ── NAV / PAGES ───────────────────────────────────────────
function showPage(name) {
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  var pg=document.getElementById('page-'+name); if(pg)pg.classList.add('active');
  document.querySelectorAll('.nav-links a').forEach(a=>a.classList.remove('active'));
  var nl=document.getElementById('nl-'+name); if(nl)nl.classList.add('active');
  window.scrollTo(0,0);
  // Lazy-load page content
  if(name==='about')loadAbout();
  if(name==='academics')loadAcademics();
  if(name==='gallery')loadGallery();
  if(name==='news')loadAllNews();
  if(name==='events')loadEvents();
  if(name==='team')loadTeam();
  if(name==='home')loadHomeVideos();
}
function toggleMob(){var m=document.getElementById('mobMenu');m.classList.toggle('open');}

// ── ABOUT ─────────────────────────────────────────────────
var _aboutLoaded=false;
function loadAbout() {
  if(_aboutLoaded)return; _aboutLoaded=true;
  fetch('api/about.php').then(r=>r.json()).then(r=>{
    var data=r.data||{};
    var icons={aim:'fa-bullseye',vision:'fa-eye',methodology:'fa-lightbulb'};
    var grid=document.getElementById('avmGrid');
    if(!grid)return;
    grid.innerHTML=Object.keys(data).map(k=>{var d=data[k];return '<div class="avm-card"><div class="avm-icon"><i class="fa-solid '+( icons[k]||'fa-star')+'"></i></div><h3>'+esc(d.title||k)+'</h3><p>'+esc(d.content||'')+'</p></div>';}).join('');
    var abtTitle=document.getElementById('abt-main-title'); if(abtTitle)abtTitle.textContent=S.SchoolName?'About '+S.SchoolName:'About Our School';
  });
  // Also load homepage about section image
  fetch('api/homepage.php').then(r=>r.json()).then(r=>{
    var hp=r.data||{};
    if(hp.about){var img=document.getElementById('hp-about-img');if(img&&hp.about.imageURL)img.src=hp.about.imageURL;var t=document.getElementById('hp-about-title');if(t&&hp.about.title)t.textContent=hp.about.title;var d=document.getElementById('hp-about-desc');if(d&&hp.about.description)d.textContent=hp.about.description;}
  });
}

// ── ACADEMICS ─────────────────────────────────────────────
var _acadLoaded=false;
function loadAcademics() {
  if(_acadLoaded)return; _acadLoaded=true;
  fetch('api/academic_levels.php').then(r=>r.json()).then(r=>{
    var grid=document.getElementById('acadGrid');
    if(!grid)return;
    if(!r.success||!r.data.length){grid.innerHTML='<p style="color:#666;grid-column:1/-1">No academic levels set up yet.</p>';return;}
    grid.innerHTML=r.data.map(a=>'<div class="acad-card"><div class="acad-img">'+(a.imageURL?'<img src="'+a.imageURL+'" alt="'+esc(a.name)+'">':'<div class="acad-img-ph"><i class="fa-solid fa-graduation-cap"></i></div>')+'</div><div class="acad-body"><h3>'+esc(a.name)+'</h3><p>'+esc(a.description||'')+'</p><a href="#admissions" onclick="showPage(\'admissions\')" class="acad-apply"><i class="fa-solid fa-pen-to-square"></i> Apply Now</a></div></div>').join('');
    var fProg=document.getElementById('ftPrograms');
    if(fProg) fProg.innerHTML=r.data.map(a=>'<li><a href="#academics" onclick="showPage(\'academics\')"><i class="fa-solid fa-chevron-right"></i> '+esc(a.name)+'</a></li>').join('');
  });
}

// ── GALLERY ───────────────────────────────────────────────
var _galLoaded=false;
function loadGallery() {
  if(_galLoaded)return; _galLoaded=true;
  fetch('api/gallery.php').then(r=>r.json()).then(r=>{
    var grid=document.getElementById('pubGalGrid');
    if(!grid)return;
    if(!r.success||!r.data.length){grid.innerHTML='<p style="color:#666;grid-column:1/-1">No photos yet.</p>';return;}
    grid.innerHTML=r.data.map(g=>'<div class="pub-gal-item"><img src="'+g.imageURL+'" alt="'+esc(g.title||'')+'" onerror="this.src=\'https://via.placeholder.com/220?text=Photo\'"><div class="gal-cap">'+esc(g.title||'')+'</div></div>').join('');
  });
}

// ── NEWS ──────────────────────────────────────────────────
var _newsLoaded=false;
function loadAllNews() {
  if(_newsLoaded)return; _newsLoaded=true;
  fetch('api/news.php').then(r=>r.json()).then(r=>{
    var el=document.getElementById('allNewsList');
    if(!el)return;
    if(!r.success||!r.data.length){el.innerHTML='<p style="color:#666;grid-column:1/-1">No news yet.</p>';return;}
    el.innerHTML=r.data.map(n=>newsCard(n)).join('');
  });
}

// ── EVENTS ────────────────────────────────────────────────
var _evLoaded=false;
function loadEvents() {
  if(_evLoaded)return; _evLoaded=true;
  fetch('api/events.php').then(r=>r.json()).then(r=>{
    var el=document.getElementById('evList');
    if(!el)return;
    if(!r.success||!r.data.length){el.innerHTML='<p style="color:#666">No events scheduled yet.</p>';return;}
    el.innerHTML=r.data.map(e=>'<div class="ev-card"><span class="ev-badge'+(e.expired?' expired':'')+'">'+( e.expired?'Past Event':'Upcoming')+'</span><div class="ev-name">'+esc(e.name)+'</div><div class="ev-date"><i class="fa-solid fa-calendar" style="margin-right:6px;color:var(--primary)"></i>'+esc(e.date||'')+(e.timeRange?' • '+esc(e.timeRange):'')+'</div>'+(e.description?'<div class="ev-desc">'+esc(e.description)+'</div>':'')+'</div>').join('');
  });
}

// ── TEAM ──────────────────────────────────────────────────
var _teamLoaded=false;
function loadTeam() {
  if(_teamLoaded)return; _teamLoaded=true;
  fetch('api/team.php').then(r=>r.json()).then(r=>{
    var grid=document.getElementById('pubTeamGrid');
    if(!grid)return;
    if(!r.success||!r.data.length){grid.innerHTML='<p style="color:#666">Team members coming soon.</p>';return;}
    grid.innerHTML=r.data.map(m=>'<div class="team-card"><div class="team-photo">'+(m.photoURL?'<img src="'+m.photoURL+'" alt="'+esc(m.name)+'">':'<div class="team-photo-ph"><i class="fa-solid fa-user"></i></div>')+'</div><div class="team-info"><div class="team-name">'+esc(m.name)+'</div><div class="team-pos">'+esc(m.position||'')+'</div></div></div>').join('');
  });
}

// ── HOME VIDEOS ───────────────────────────────────────────
var _vidLoaded=false;
function loadHomeVideos() {
  if(_vidLoaded)return; _vidLoaded=true;
  fetch('api/videos.php').then(r=>r.json()).then(r=>{
    var grid=document.getElementById('homeVidGrid');
    if(!grid)return;
    if(!r.success||!r.data.length){grid.parentElement.style.display='none';return;}
    grid.innerHTML=r.data.slice(0,4).map(v=>'<div class="vid-item"><iframe src="'+toEmbed(v.url)+'" allowfullscreen allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture"></iframe></div>').join('');
  });
}

// ── ADMISSIONS ────────────────────────────────────────────
function submitAdmission() {
  var name=document.getElementById('a-name').value.trim(),cls=document.getElementById('a-class').value.trim();
  if(!name||!cls){showMsg('adm-msg','Please fill all required fields.','error');return;}
  var extra={
    age: document.getElementById('a-age').value,
    hometown: document.getElementById('a-home').value,
    address: document.getElementById('a-addr').value,
    lastClass: document.getElementById('a-lastclass').value,
    father: document.getElementById('a-father').value,
    fOcc: document.getElementById('a-focc').value,
    fWork: document.getElementById('a-fwork').value,
    fTel: document.getElementById('a-ftel').value,
    fEmail: document.getElementById('a-femail').value,
    mother: document.getElementById('a-mother').value,
    mOcc: document.getElementById('a-mocc').value,
    mWork: document.getElementById('a-mwork').value,
    mTel: document.getElementById('a-mtel').value,
    mEmail: document.getElementById('a-memail').value,
    siblings: document.getElementById('a-siblings').value
  };
  var data={action:'submit',studentName:name,class_:cls,parentName:(document.getElementById('a-father').value||document.getElementById('a-mother').value),phone:(document.getElementById('a-ftel').value||document.getElementById('a-mtel').value),email:document.getElementById('a-femail').value,dob:document.getElementById('a-dob').value,nationality:document.getElementById('a-nat').value,lastSchool:document.getElementById('a-last').value,howHeard:document.getElementById('a-how').value,extra:extra};
  fetch('api/admissions.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)}).then(r=>r.json()).then(r=>{
    if(r.success){showMsg('adm-msg','✅ Application submitted! We will be in touch soon.','success');['a-name','a-class','a-age','a-home','a-addr','a-lastclass','a-father','a-focc','a-fwork','a-ftel','a-femail','a-mother','a-mocc','a-mwork','a-mtel','a-memail','a-siblings','a-dob','a-nat','a-last','a-how'].forEach(id=>{var el=document.getElementById(id);if(el)el.value='';});}
    else showMsg('adm-msg','Error: '+(r.error||'Please try again.'),'error');
  }).catch(()=>showMsg('adm-msg','Connection error. Please try again.','error'));
}

// ── STAFF APPLICATION ─────────────────────────────────────
function submitStaffApp() {
  var name=document.getElementById('jt-name').value.trim(),email=document.getElementById('jt-email').value.trim(),phone=document.getElementById('jt-phone').value.trim(),pos=document.getElementById('jt-pos').value.trim(),why=document.getElementById('jt-why').value.trim();
  var cv=document.getElementById('jt-cv').files[0];
  if(!name||!email||!phone||!pos||!cv){showMsg('st-msg','Please fill all required fields including CV.','error');return;}
  showMsg('st-msg','Uploading file, please wait...','success');
  var r=new FileReader();
  r.onload=function(e){
    var b64=e.target.result.split(',')[1];
    var data={action:'submit',fullName:name,email:email,phone:phone,position:pos,qualifications:why,cvBase64:b64,cvFilename:cv.name};
    fetch('api/staff.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)}).then(r=>r.json()).then(r=>{if(r.success){showMsg('st-msg','✅ Application submitted successfully!','success');['jt-name','jt-email','jt-phone','jt-pos','jt-why','jt-cv'].forEach(id=>{var el=document.getElementById(id);if(el)el.value='';});}else showMsg('st-msg','Error: '+(r.error||'Please try again.'),'error');}).catch(()=>showMsg('st-msg','Connection error. Please try again.','error'));
  };
  r.readAsDataURL(cv);
}

// ── ENQUIRIES ───────────────────────────────────────────────
function submitEnquiry() {
  var name=document.getElementById('enq-name').value.trim();
  var email=document.getElementById('enq-email').value.trim();
  var msg=document.getElementById('enq-msg').value.trim();
  if(!name||!email||!msg){showMsg('enq-alert','Please fill all fields.','error');return;}
  var data={action:'submit',name:name,email:email,message:msg};
  fetch('api/enquiries.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)}).then(r=>r.json()).then(r=>{
    if(r.success){
      showMsg('enq-alert','✅ Message sent! We will get back to you shortly.','success');
      document.getElementById('enq-name').value='';
      document.getElementById('enq-email').value='';
      document.getElementById('enq-msg').value='';
    } else {
      showMsg('enq-alert','Error: '+(r.error||'Please try again.'),'error');
    }
  }).catch(()=>showMsg('enq-alert','Connection error. Please try again.','error'));
}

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

function showMsg(id,msg,type){var el=document.getElementById(id);if(el){el.innerHTML='<div class="'+type+'-msg">'+msg+'</div>';setTimeout(()=>el.innerHTML='',6000);}}
