<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<link rel="stylesheet" href="assets/dashboard.css">
</head>
<body>
<div id="sidebarOverlay" onclick="closeSidebar()"></div>
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <div class="sb-logo-placeholder" id="sbLogoWrap"><i class="fa-solid fa-school"></i></div>
    <div><div class="sb-name" id="sbName">School Admin</div><div class="sb-sub">Management Portal</div></div>
  </div>
  <nav class="sb-nav">
    <div class="nav-group">Content</div>
    <div class="nav-item" onclick="nav('dashboard');closeSidebar()"><i class="fa-solid fa-gauge-high"></i> Dashboard</div>
    <div class="nav-item" onclick="nav('settings');closeSidebar()"><i class="fa-solid fa-sliders"></i> Settings</div>
    <div class="nav-item" onclick="nav('theme');closeSidebar()"><i class="fa-solid fa-swatchbook"></i> Theme Templates</div>
    <div class="nav-item" onclick="nav('carousel');closeSidebar()"><i class="fa-solid fa-images"></i> Hero Carousel</div>
    <div class="nav-item" onclick="nav('homepage');closeSidebar()"><i class="fa-solid fa-house"></i> Homepage</div>
    <div class="nav-item" onclick="nav('news');closeSidebar()"><i class="fa-solid fa-newspaper"></i> News</div>
    <div class="nav-item" onclick="nav('events');closeSidebar()"><i class="fa-solid fa-calendar-days"></i> Events</div>
    <div class="nav-item" onclick="nav('gallery');closeSidebar()"><i class="fa-solid fa-images"></i> Photo Gallery</div>
    <div class="nav-item" onclick="nav('videos');closeSidebar()"><i class="fa-brands fa-youtube"></i> Videos</div>
    <div class="nav-item" onclick="nav('adverts');closeSidebar()"><i class="fa-solid fa-rectangle-ad"></i> Adverts</div>
    <div class="nav-item" onclick="nav('links');closeSidebar()"><i class="fa-solid fa-link"></i> Quick Links</div>
    <div class="nav-group">School</div>
    <div class="nav-item" onclick="nav('about-content');closeSidebar()"><i class="fa-solid fa-bullseye"></i> Aim / Vision</div>
    <div class="nav-item" onclick="nav('academics');closeSidebar()"><i class="fa-solid fa-graduation-cap"></i> Academics</div>
    <div class="nav-item" onclick="nav('team');closeSidebar()"><i class="fa-solid fa-people-group"></i> Our Team</div>
    <div class="nav-group">Applications</div>
    <div class="nav-item" onclick="nav('admissions');closeSidebar()"><i class="fa-solid fa-file-lines"></i> Student Admissions</div>
    <div class="nav-item" onclick="nav('staff-apps');closeSidebar()"><i class="fa-solid fa-briefcase"></i> Staff Applications</div>
    <div class="nav-item" onclick="nav('enquiries');closeSidebar()"><i class="fa-solid fa-envelope-open-text"></i> Contact Enquiries</div>
    <div class="nav-group">Resources</div>
    <div class="nav-item" onclick="nav('documents');closeSidebar()"><i class="fa-solid fa-folder-open"></i> School Documents</div>
    <div class="nav-item" onclick="nav('activity');closeSidebar()"><i class="fa-solid fa-clock-rotate-left"></i> Activity Logs</div>
  </nav>
  <div class="sb-footer" onclick="logout()"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</div>
</aside>

<main class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:10px;">
      <button onclick="toggleSidebar()" style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:18px;padding:4px;"><i class="fa-solid fa-bars"></i></button>
    </div>
    <div style="display:flex;flex-direction:column;justify-content:center;">
      <div id="adminGreeting" style="font-size:14px;font-weight:700;color:var(--text);">Welcome!</div>
      <div id="adminClock" style="font-size:11px;color:var(--muted);"></div>
    </div>
    <h2 id="pageTitle" style="flex:1;font-size:18px;margin:0 0 0 12px;">Dashboard</h2>
    <div class="topbar-right" style="gap:8px;">
      <span class="school-badge" id="schoolBadge">School</span>
      <button title="Refresh" onclick="refreshAdmin()" style="background:none;border:1.5px solid var(--border);border-radius:8px;padding:7px 11px;cursor:pointer;color:var(--muted);font-size:14px;"><i class="fa-solid fa-rotate-right"></i></button>
      <button id="notifBtn" title="Notifications" onclick="toggleNotif()" style="position:relative;background:none;border:1.5px solid var(--border);border-radius:8px;padding:7px 11px;cursor:pointer;color:var(--muted);font-size:14px;">
        <i class="fa-solid fa-bell"></i>
        <span id="notifBadge" style="display:none;position:absolute;top:-6px;right:-6px;background:#e53935;color:#fff;font-size:9px;font-weight:700;border-radius:50%;min-width:16px;height:16px;line-height:16px;text-align:center;">0</span>
      </button>
      <button class="btn btn-outline btn-sm" onclick="window.open('index.php','_blank')"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Website</button>
    </div>
  </div>

  <div id="notifPanel" style="display:none;position:fixed;top:64px;right:16px;width:300px;background:#fff;border-radius:14px;box-shadow:0 8px 32px rgba(0,0,0,.18);border:1px solid var(--border);z-index:9999;overflow:hidden;">
    <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
      <strong style="font-size:14px;"><i class="fa-solid fa-bell" style="color:var(--primary);margin-right:6px;"></i>Notifications</strong>
      <button onclick="document.getElementById('notifPanel').style.display='none'" style="background:none;border:none;cursor:pointer;font-size:16px;color:var(--muted);"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div id="notifContent" style="padding:14px 16px;font-size:13px;min-height:60px;">Loading…</div>
    <div style="padding:10px 16px;border-top:1px solid var(--border);display:flex;gap:8px;">
      <button class="btn btn-ghost btn-sm" onclick="nav('admissions');document.getElementById('notifPanel').style.display='none';">Admissions</button>
      <button class="btn btn-ghost btn-sm" onclick="nav('staff-apps');document.getElementById('notifPanel').style.display='none';">Staff Apps</button>
    </div>
  </div>

  <div class="content">
    <!-- DASHBOARD -->
    <div id="sec-dashboard" class="section active">
      <div class="stats-grid">
        <div class="stat-card"><div class="stat-ico"><i class="fa-solid fa-newspaper"></i></div><div><div class="stat-num" id="st-news">—</div><div class="stat-lbl">News Articles</div></div></div>
        <div class="stat-card"><div class="stat-ico"><i class="fa-solid fa-calendar-days"></i></div><div><div class="stat-num" id="st-events">—</div><div class="stat-lbl">Events</div></div></div>
        <div class="stat-card"><div class="stat-ico"><i class="fa-solid fa-camera"></i></div><div><div class="stat-num" id="st-gallery">—</div><div class="stat-lbl">Gallery Photos</div></div></div>
        <div class="stat-card"><div class="stat-ico"><i class="fa-brands fa-youtube"></i></div><div><div class="stat-num" id="st-videos">—</div><div class="stat-lbl">Videos</div></div></div>
        <div class="stat-card"><div class="stat-ico"><i class="fa-solid fa-file-lines"></i></div><div><div class="stat-num" id="st-admissions">—</div><div class="stat-lbl">Admissions</div></div></div>
        <div class="stat-card"><div class="stat-ico"><i class="fa-solid fa-eye"></i></div><div><div class="stat-num" id="st-visits">—</div><div class="stat-lbl">Page Visits</div></div></div>
        <div class="stat-card"><div class="stat-ico"><i class="fa-solid fa-people-group"></i></div><div><div class="stat-num" id="st-team">—</div><div class="stat-lbl">Team Members</div></div></div>
        <div class="stat-card"><div class="stat-ico"><i class="fa-solid fa-briefcase"></i></div><div><div class="stat-num" id="st-staffApps">—</div><div class="stat-lbl">Staff Applications</div></div></div>
      </div>
      <div class="chart-row">
        <div class="card" style="margin-bottom:0"><div class="card-title"><i class="fa-solid fa-chart-bar"></i> Content Overview</div><canvas id="analyticsChart" style="max-height:200px"></canvas></div>
        <div class="card" style="margin-bottom:0"><div class="card-title"><i class="fa-solid fa-chart-pie"></i> Distribution</div><canvas id="donutChart" style="max-height:200px"></canvas></div>
      </div>
      <div class="card" style="margin-top:16px"><div class="card-title"><i class="fa-solid fa-rocket"></i> Welcome to the Admin Portal</div><p style="color:var(--muted);font-size:14px;line-height:1.7;">Use the sidebar to manage your school website. Start with <strong>General Settings</strong> to configure your school name, logo and contacts.</p></div>
    </div>

    <!-- SETTINGS -->
    <div id="sec-settings" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-sliders"></i> General Settings</div>
        <div class="form-row">
          <div class="fg"><label>School Name *</label><input id="s-name" placeholder="e.g. Greenfield Academy"></div>
          <div class="fg"><label>New Admin Password</label><input type="password" id="s-pass" placeholder="Leave blank to keep current"></div>
        </div>
        <div class="form-row">
          <div class="fg"><label>Phone Number</label><input id="s-phone" placeholder="+1 000 000 0000"></div>
          <div class="fg"><label>Email Address</label><input type="email" id="s-email" placeholder="info@school.edu"></div>
        </div>
        <div class="fg"><label>School Address</label><input id="s-addr" placeholder="123 School Street, City"></div>
        <div class="fg"><label>Footer Text</label><input id="s-footer" placeholder="© 2025 My School. All rights reserved."></div>
        <div class="fg"><label>School Logo URL</label><input id="s-logo" placeholder="https://…"></div>
        <div class="fg"><label>Upload Logo</label><input type="file" id="logo-file" accept="image/*" onchange="previewSingle(this,'logo-prev')"><div class="photo-preview-strip" id="logo-prev"></div></div>
        <div class="form-row">
          <div class="fg"><label><i class="fa-brands fa-facebook-f" style="color:#1877f2"></i> Facebook</label><input id="s-fb" placeholder="https://facebook.com/school"></div>
          <div class="fg"><label><i class="fa-brands fa-x-twitter"></i> Twitter/X</label><input id="s-tw" placeholder="https://x.com/school"></div>
        </div>
        <div class="form-row">
          <div class="fg"><label><i class="fa-brands fa-instagram" style="color:#e1306c"></i> Instagram</label><input id="s-ig" placeholder="https://instagram.com/school"></div>
          <div class="fg"><label><i class="fa-brands fa-youtube" style="color:#ff0000"></i> YouTube</label><input id="s-yt" placeholder="https://youtube.com/@school"></div>
        </div>
        <div class="fg"><label>Admission Form PDF URL</label><input id="s-admform" placeholder="https://…pdf link"></div>
        <button class="btn btn-primary" onclick="saveSettings()"><i class="fa-solid fa-floppy-disk"></i> Save Settings</button>
      </div>
    </div>

    <!-- CAROUSEL -->
    <div id="sec-carousel" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-images"></i> Add Hero Slide</div>
        <div class="form-row">
          <div class="fg"><label>Slide Title *</label><input id="sl-title" placeholder="Welcome to Our School"></div>
          <div class="fg"><label>Subtitle</label><input id="sl-sub" placeholder="Excellence in Education"></div>
        </div>
        <div class="fg"><label>Slide Image</label><input type="file" id="sl-file" accept="image/*" onchange="previewSingle(this,'sl-prev')"><div class="photo-preview-strip" id="sl-prev"></div><input id="sl-url" placeholder="Or paste image URL…" style="margin-top:8px;width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;outline:none;"></div>
        <button class="btn btn-primary" onclick="addSlide()"><i class="fa-solid fa-plus"></i> Add Slide</button>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-list"></i> Current Slides</div><div class="slide-list" id="slideList"><p style="color:var(--muted)">Loading…</p></div></div>
    </div>

    <!-- HOMEPAGE -->
    <div id="sec-homepage" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-house"></i> Homepage Content Manager</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
          <button class="btn btn-ghost btn-sm" onclick="loadHP('hero')"><i class="fa-solid fa-panorama"></i> Hero Text</button>
          <button class="btn btn-ghost btn-sm" onclick="loadHP('about')"><i class="fa-solid fa-school"></i> About Preview</button>
          <button class="btn btn-ghost btn-sm" onclick="loadHP('mission')"><i class="fa-solid fa-bullseye"></i> Mission</button>
        </div>
        <div class="fg"><label>Editing Section: <strong id="hp-sec-name" style="color:var(--primary)">hero</strong></label><input type="hidden" id="hp-sec" value="hero"></div>
        <div class="fg"><label>Title</label><input id="hp-title"></div>
        <div class="fg"><label>Description / Body Text</label><textarea id="hp-desc" rows="4"></textarea></div>
        <div class="fg"><label>Section Image URL</label><input id="hp-img" placeholder="Or paste URL…"><input type="file" id="hp-file" accept="image/*" onchange="previewSingle(this,'hp-img-prev')" style="margin-top:8px;"><div class="photo-preview-strip" id="hp-img-prev"></div></div>
        <button class="btn btn-primary" onclick="saveHP()"><i class="fa-solid fa-floppy-disk"></i> Save Section</button>
      </div>
    </div>

    <!-- NEWS -->
    <div id="sec-news" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-circle-plus"></i> <span id="news-form-title">Add News Article</span></div>
        <input type="hidden" id="news-id">
        <div class="fg"><label>Headline *</label><input id="news-title" placeholder="News headline…"></div>
        <div class="fg"><label>Content *</label><textarea id="news-body" rows="5" placeholder="Full article…"></textarea></div>
        <div class="fg"><label>Featured Image</label><input type="file" id="news-file" accept="image/*" onchange="previewSingle(this,'news-img-prev')"><div class="photo-preview-strip" id="news-img-prev"></div><input id="news-img" placeholder="Or paste image URL…" style="margin-top:8px;width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;outline:none;"></div>
        <div style="display:flex;gap:8px;"><button class="btn btn-primary" onclick="saveNews()"><i class="fa-solid fa-paper-plane"></i> Publish</button><button class="btn btn-outline" onclick="clearNews()"><i class="fa-solid fa-xmark"></i> Clear</button></div>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-list"></i> All News</div><div class="table-wrap"><table><thead><tr><th>Image</th><th>Headline</th><th>Date</th><th>Actions</th></tr></thead><tbody id="newsList"><tr><td colspan="4" style="text-align:center;color:var(--muted)">Loading…</td></tr></tbody></table></div></div>
    </div>

    <!-- EVENTS -->
    <div id="sec-events" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-circle-plus"></i> <span id="ev-form-title">Add Event</span></div>
        <input type="hidden" id="ev-id">
        <div class="form-row">
          <div class="fg"><label>Event Name *</label><input id="ev-name" placeholder="Sports Day…"></div>
          <div class="fg"><label>Date *</label><input type="date" id="ev-date"></div>
        </div>
        <div class="fg"><label>Description</label><textarea id="ev-desc" rows="3"></textarea></div>
        <div style="display:flex;gap:8px;"><button class="btn btn-primary" onclick="saveEvent()"><i class="fa-solid fa-calendar-plus"></i> Save Event</button><button class="btn btn-outline" onclick="clearEvent()"><i class="fa-solid fa-xmark"></i> Clear</button></div>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-list"></i> All Events</div><div class="table-wrap"><table><thead><tr><th>Event</th><th>Date</th><th>Actions</th></tr></thead><tbody id="eventList"><tr><td colspan="3" style="text-align:center;color:var(--muted)">Loading…</td></tr></tbody></table></div></div>
    </div>

    <!-- GALLERY -->
    <div id="sec-gallery" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Gallery Photos</div>
        <div class="fg"><label>Caption (optional)</label><input id="gal-caption" placeholder="e.g. Prize Giving Day 2024"></div>
        <div class="fg"><label>Select Photos (multiple)</label><input type="file" id="gal-files" accept="image/*" multiple onchange="previewGalleryFiles(this)"><div class="photo-preview-strip" id="gal-preview"></div></div>
        <button class="btn btn-primary" onclick="uploadGallery()"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Photos</button>
        <div id="gal-progress" style="margin-top:12px;display:none;"><div style="background:#e0e6ef;border-radius:6px;height:8px;overflow:hidden;"><div id="gal-bar" style="height:100%;background:var(--primary);width:0%;transition:width .3s;"></div></div><p id="gal-status" style="font-size:12px;color:var(--muted);margin-top:6px;"></p></div>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-images"></i> Gallery Photos</div><div class="gal-grid" id="galGrid"><p style="color:var(--muted)">Loading…</p></div></div>
    </div>

    <!-- VIDEOS -->
    <div id="sec-videos" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-brands fa-youtube"></i> Add Video Link</div>
        <div class="form-row">
          <div class="fg"><label>Video Title *</label><input id="vid-title" placeholder="School Assembly 2024"></div>
          <div class="fg"><label>Video URL *</label><input id="vid-url" placeholder="https://youtube.com/watch?v=…"></div>
        </div>
        <button class="btn btn-primary" onclick="addVideo()"><i class="fa-solid fa-plus"></i> Add Video</button>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-film"></i> All Videos</div><div class="vid-grid" id="vidGrid"><p style="color:var(--muted)">Loading…</p></div></div>
    </div>

    <!-- ADVERTS -->
    <div id="sec-adverts" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-rectangle-ad"></i> Add Advert Banner</div>
        <div class="form-row">
          <div class="fg"><label>Advert Title *</label><input id="adv-title" placeholder="Back to School Offer"></div>
          <div class="fg"><label>Click-Through URL</label><input id="adv-link" placeholder="https://advertiser.com"></div>
        </div>
        <div class="fg"><label>Banner Image</label><input type="file" id="adv-file" accept="image/*" onchange="previewSingle(this,'adv-img-prev')"><div class="photo-preview-strip" id="adv-img-prev"></div><input id="adv-img" placeholder="Or paste image URL…" style="margin-top:8px;width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;outline:none;"></div>
        <button class="btn btn-primary" onclick="addAdvert()"><i class="fa-solid fa-plus"></i> Add Advert</button>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-list"></i> All Adverts</div><div class="adv-grid" id="advGrid"><p style="color:var(--muted)">Loading…</p></div></div>
    </div>

    <!-- LINKS -->
    <div id="sec-links" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-circle-plus"></i> Add Quick Link</div>
        <div class="form-row">
          <div class="fg"><label>Link Name *</label><input id="lnk-name" placeholder="Student Portal"></div>
          <div class="fg"><label>Icon (emoji)</label><input id="lnk-icon" placeholder="🎓" maxlength="4"></div>
        </div>
        <div class="fg"><label>URL *</label><input id="lnk-url" placeholder="https://…"></div>
        <button class="btn btn-primary" onclick="addLink()"><i class="fa-solid fa-plus"></i> Add Link</button>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-link"></i> Current Links</div><div id="linkList" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:10px;"></div></div>
    </div>

    <!-- ABOUT CONTENT -->
    <div id="sec-about-content" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-bullseye"></i> Aim, Vision &amp; Methodology</div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
          <button class="btn btn-ghost btn-sm" onclick="loadAVM('aim')"><i class="fa-solid fa-bullseye"></i> Our Aim</button>
          <button class="btn btn-ghost btn-sm" onclick="loadAVM('vision')"><i class="fa-solid fa-eye"></i> Our Vision</button>
          <button class="btn btn-ghost btn-sm" onclick="loadAVM('methodology')"><i class="fa-solid fa-lightbulb"></i> Methodology</button>
        </div>
        <div class="fg"><label>Editing: <strong id="avm-key-name" style="color:var(--primary)">aim</strong></label><input type="hidden" id="avm-key" value="aim"></div>
        <div class="fg"><label>Title</label><input id="avm-title"></div>
        <div class="fg"><label>Content</label><textarea id="avm-content" rows="5"></textarea></div>
        <button class="btn btn-primary" onclick="saveAVM()"><i class="fa-solid fa-floppy-disk"></i> Save</button>
      </div>
    </div>

    <!-- ACADEMICS -->
    <div id="sec-academics" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-circle-plus"></i> <span id="acad-form-title">Add Academic Level</span></div>
        <input type="hidden" id="acad-id">
        <div class="form-row">
          <div class="fg"><label>Level Name *</label><input id="acad-name" placeholder="e.g. Preschool World"></div>
          <div class="fg"><label>Display Order</label><input type="number" id="acad-order" placeholder="1" min="1"></div>
        </div>
        <div class="fg"><label>Description</label><textarea id="acad-desc" rows="3"></textarea></div>
        <div class="fg"><label>Level Photo</label><input type="file" id="acad-file" accept="image/*" onchange="previewSingle(this,'acad-img-prev')"><div class="photo-preview-strip" id="acad-img-prev"></div><input id="acad-img" placeholder="Or paste URL…" style="margin-top:8px;width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;outline:none;"></div>
        <div style="display:flex;gap:8px;"><button class="btn btn-primary" onclick="saveAcadLevel()"><i class="fa-solid fa-floppy-disk"></i> Save Level</button><button class="btn btn-outline" onclick="clearAcadForm()"><i class="fa-solid fa-xmark"></i> Clear</button></div>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-list"></i> All Academic Levels</div><div class="table-wrap"><table><thead><tr><th>Image</th><th>Name</th><th>Order</th><th>Actions</th></tr></thead><tbody id="acadList"><tr><td colspan="4" style="text-align:center;color:var(--muted)">Loading…</td></tr></tbody></table></div></div>
    </div>

    <!-- TEAM -->
    <div id="sec-team" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-user-plus"></i> Add Team Member</div>
        <div class="form-row">
          <div class="fg"><label>Full Name *</label><input id="tm-name" placeholder="e.g. Mr. John Mensah"></div>
          <div class="fg"><label>Position / Title *</label><input id="tm-pos" placeholder="e.g. Headmaster"></div>
        </div>
        <div class="fg"><label>Display Order</label><input type="number" id="tm-order" placeholder="1" min="1"></div>
        <div class="fg"><label>Photo</label><input type="file" id="tm-file" accept="image/*" onchange="previewSingle(this,'tm-prev')"><div class="photo-preview-strip" id="tm-prev"></div><input id="tm-img" placeholder="Or paste photo URL…" style="margin-top:8px;width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;outline:none;"></div>
        <button class="btn btn-primary" onclick="addTeamMember()"><i class="fa-solid fa-user-plus"></i> Add Member</button>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-people-group"></i> Team Members</div><div id="teamGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;"></div></div>
    </div>

    <!-- ADMISSIONS -->
    <div id="sec-admissions" class="section">
      <div class="card"><div class="card-title"><i class="fa-solid fa-file-lines"></i> Admission Applications</div>
        <div class="table-wrap"><table><thead><tr><th>Student</th><th>Class</th><th>Parent</th><th>Phone</th><th>Date</th><th>Status</th><th>Update</th></tr></thead><tbody id="admList"><tr><td colspan="7" style="text-align:center;color:var(--muted)">Loading…</td></tr></tbody></table></div>
      </div>
    </div>

    <!-- STAFF APPS -->
    <div id="sec-staff-apps" class="section">
      <div class="card"><div class="card-title"><i class="fa-solid fa-briefcase"></i> Staff Job Applications</div>
        <div class="table-wrap"><table><thead><tr><th>Name</th><th>Position</th><th>Email</th><th>Phone</th><th>Date</th><th>CV</th><th>Status</th><th>Appointment</th><th>Action</th></tr></thead><tbody id="staffList"><tr><td colspan="9" style="text-align:center;color:var(--muted)">Loading…</td></tr></tbody></table></div>
      </div>
    </div>

    <!-- ENQUIRIES -->
    <div id="sec-enquiries" class="section">
      <div class="card"><div class="card-title"><i class="fa-solid fa-envelope-open-text"></i> Contact Enquiries</div>
        <div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th><th>Status</th><th>Action</th></tr></thead><tbody id="enqList"><tr><td colspan="6" style="text-align:center;color:var(--muted)">Loading…</td></tr></tbody></table></div>
      </div>
    </div>

    <!-- DOCUMENTS -->
    <div id="sec-documents" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-cloud-arrow-up"></i> Upload School Document</div>
        <div class="form-row">
          <div class="fg"><label>Document Type *</label><select id="doc-type"><option value="admission">Admission Form</option><option value="requirements">Admission Requirements</option><option value="prospectus">School Prospectus</option><option value="conduct">Code of Conduct</option><option value="anthem">School Anthem</option><option value="custom">Other Document</option></select></div>
          <div class="fg"><label>Document Title *</label><input id="doc-title" placeholder="e.g. Admission Requirements 2025"></div>
        </div>
        <div class="fg"><label>Select File (PDF, Word, MP3, MP4)</label><input type="file" id="doc-file" accept=".pdf,.doc,.docx,.mp3,.mp4"><p id="doc-file-name" style="font-size:12px;color:var(--primary);margin-top:4px;font-weight:600;"></p></div>
        <button class="btn btn-primary" onclick="uploadDoc()"><i class="fa-solid fa-cloud-arrow-up"></i> Upload Document</button>
        <div id="doc-progress" style="margin-top:10px;display:none;"><div style="background:#e0e6ef;border-radius:6px;height:6px;overflow:hidden;"><div id="doc-bar" style="height:100%;background:var(--primary);width:0%;transition:width .3s"></div></div><p id="doc-status" style="font-size:12px;color:var(--muted);margin-top:5px;"></p></div>
      </div>
      <div class="card"><div class="card-title"><i class="fa-solid fa-folder-open"></i> Uploaded Documents</div><div id="docList"><p style="color:var(--muted)">Loading…</p></div></div>
    </div>

    <!-- ACTIVITY -->
    <div id="sec-activity" class="section">
      <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
          <div class="card-title" style="margin:0"><i class="fa-solid fa-clock-rotate-left"></i> Activity Logs</div>
          <button class="btn btn-ghost btn-sm" onclick="loadActLogs()"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
        </div>
        <div id="actLogList"><p style="color:var(--muted)">Loading…</p></div>
      </div>
    </div>

    <!-- THEME -->
    <div id="sec-theme" class="section">
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-swatchbook"></i> Theme Templates</div>
        <p style="color:var(--muted);font-size:13px;margin-bottom:16px;">Choose a pre-built school theme or customise your own colors.</p>
        <div class="preset-grid" id="themePresets"></div>
        <hr style="margin:16px 0;border:none;border-top:1px solid var(--border);">
        <div class="card-title" style="font-size:13px;margin-bottom:10px;"><i class="fa-solid fa-palette"></i> Custom Colors</div>
        <div class="form-row">
          <div class="fg"><label>Primary Color</label><div style="display:flex;gap:10px;align-items:center;"><input type="color" id="t-primary" value="#1a73e8" oninput="prevTheme()"><input id="t-primary-hex" placeholder="#1a73e8" style="width:120px;" oninput="syncColor('primary')"></div></div>
          <div class="fg"><label>Secondary Color</label><div style="display:flex;gap:10px;align-items:center;"><input type="color" id="t-secondary" value="#0d47a1" oninput="prevTheme()"><input id="t-secondary-hex" placeholder="#0d47a1" style="width:120px;" oninput="syncColor('secondary')"></div></div>
        </div>
        <div id="theme-preview" style="padding:18px 24px;border-radius:10px;background:#1a73e8;display:flex;align-items:center;justify-content:space-between;gap:10px;margin:12px 0;">
          <div style="color:#fff;font-size:16px;font-weight:800;"><i class="fa-solid fa-school"></i> &nbsp;School Name</div>
          <button id="prev-btn" style="padding:8px 18px;background:#0d47a1;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer;">Apply Now</button>
        </div>
        <div class="fg" style="margin-top:16px;margin-bottom:16px;">
          <label><i class="fa-solid fa-chess-board"></i> Background Pattern</label>
          <select id="t-pattern" style="width:100%;padding:10px 13px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;background:#fff;outline:none;">
            <option value="">None (Solid Color)</option>
            <option value="dots">Polka Dots</option>
            <option value="grid">Grid Lines</option>
            <option value="diagonal">Diagonal Stripes</option>
            <option value="doodle">Doodles</option>
          </select>
        </div>
        <button class="btn btn-primary" onclick="saveTheme()"><i class="fa-solid fa-palette"></i> Apply Theme</button>
      </div>
    </div>

  </div><!-- /content -->
</main>

<!-- CHATBOT -->
<button class="chatbot-btn" onclick="toggleChat()" title="AI Assistant"><i class="fa-solid fa-message"></i></button>
<div class="chatbot-panel" id="chatPanel" style="display:none;">
  <div class="chatbot-header"><i class="fa-solid fa-robot"></i><span>School Assistant</span><button onclick="toggleChat()" style="margin-left:auto;background:rgba(255,255,255,.2);border:none;border-radius:6px;padding:4px 8px;color:#fff;cursor:pointer;"><i class="fa-solid fa-xmark"></i></button></div>
  <div class="chatbot-msgs" id="chatMsgs"></div>
  <div class="chatbot-inp"><input id="chatInput" placeholder="Ask me anything…" onkeydown="if(event.key==='Enter')sendChat()"><button onclick="sendChat()"><i class="fa-solid fa-paper-plane"></i></button></div>
</div>

<div id="toast"><i class="fa-solid fa-circle-check" id="toast-icon"></i><span id="toast-msg"></span></div>
<script src="assets/dashboard.js"></script>
</body>
</html>
