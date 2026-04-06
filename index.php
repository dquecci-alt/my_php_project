<?php
// Increment visit count on every page load
require_once __DIR__ . '/includes/functions.php';
incrementVisitCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>School Website</title>
<meta name="description" content="Welcome to our school website.">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="assets/public.css">
</head>
<body>
<div id="loader"><div class="spin"></div><p id="loader-text" style="color:#666;font-size:14px;">Loading…</p></div>

<header>
  <nav id="mainNav">
    <a class="brand" href="#home" onclick="showPage('home')">
      <div class="brand-logo-ph" id="navLogoWrap"><i class="fa-solid fa-school"></i></div>
      <span class="brand-name" id="navSchoolName">School</span>
    </a>
    <div class="nav-links">
      <a href="#home" onclick="showPage('home')" id="nl-home" class="active">Home</a>
      <a href="#about" onclick="showPage('about')" id="nl-about">About</a>
      <a href="#academics" onclick="showPage('academics')" id="nl-academics">Academics</a>
      <a href="#gallery" onclick="showPage('gallery')" id="nl-gallery">Gallery</a>
      <a href="#news" onclick="showPage('news')" id="nl-news">News</a>
      <a href="#events" onclick="showPage('events')" id="nl-events">Events</a>
      <a href="#team" onclick="showPage('team')" id="nl-team">Our Team</a>
      <a href="#contact" onclick="showPage('contact')" id="nl-contact">Contact</a>
      <div class="nav-dropdown" id="linksDropdown">
        <span><i class="fa-solid fa-link"></i> Quick Links <i class="fa-solid fa-chevron-down" style="font-size:10px;"></i></span>
        <div class="nav-dropdown-menu" id="quickLinksMenu"></div>
      </div>
      <a href="#admissions" onclick="showPage('admissions')" class="nav-apply"><i class="fa-solid fa-pen-to-square"></i> Apply Now</a>
    </div>
    <button class="hamburger" onclick="toggleMob()"><i class="fa-solid fa-bars"></i></button>
  </nav>
  <div class="mob-menu" id="mobMenu">
    <a href="#home" onclick="showPage('home');toggleMob()">Home</a>
    <a href="#about" onclick="showPage('about');toggleMob()">About</a>
    <a href="#academics" onclick="showPage('academics');toggleMob()">Academics</a>
    <a href="#gallery" onclick="showPage('gallery');toggleMob()">Gallery</a>
    <a href="#news" onclick="showPage('news');toggleMob()">News</a>
    <a href="#events" onclick="showPage('events');toggleMob()">Events</a>
    <a href="#team" onclick="showPage('team');toggleMob()">Our Team</a>
    <a href="#contact" onclick="showPage('contact');toggleMob()">Contact</a>
    <a href="#admissions" onclick="showPage('admissions');toggleMob()">Apply Now</a>
  </div>
</header>

<!-- ADVERT BAR -->
<div class="advert-bar" id="advertBar">
  <div class="advert-scroll" id="advertScroll"></div>
</div>

<!-- ═══ PAGE: HOME ═══ -->
<div id="page-home" class="page active">
  <!-- HERO CAROUSEL -->
  <div class="carousel" id="heroCarousel">
    <div class="car-track" id="carTrack"></div>
    <button class="car-arrow car-prev" onclick="carMove(-1)"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="car-arrow car-next" onclick="carMove(1)"><i class="fa-solid fa-chevron-right"></i></button>
    <div class="car-dots" id="carDots"></div>
  </div>

  <!-- STATS BAR -->
  <div class="stats-bar">
    <div class="stats-row">
      <div><div class="stat-num" id="pub-admCount">0</div><div class="stat-lbl">Applications</div></div>
      <div><div class="stat-num" id="pub-newsCount">0</div><div class="stat-lbl">News Articles</div></div>
      <div><div class="stat-num" id="pub-gallCount">0</div><div class="stat-lbl">Gallery Photos</div></div>
      <div><div class="stat-num" id="pub-teamCount">0</div><div class="stat-lbl">Team Members</div></div>
    </div>
  </div>

  <!-- ABOUT PREVIEW -->
  <section id="about-preview" style="background:#fff;">
    <div class="container">
      <div class="about-grid">
        <div class="about-img-box"><img id="hp-about-img" src="https://via.placeholder.com/600x400?text=Our+School" alt="About"></div>
        <div>
          <div class="tag"><i class="fa-solid fa-school"></i> About Us</div>
          <h2 class="sec-title" id="hp-about-title">About Our School</h2>
          <p style="color:var(--muted);font-size:15px;line-height:1.8;" id="hp-about-desc">We are a premier school dedicated to holistic education.</p>
          <ul class="val-list">
            <li><i class="fa-solid fa-check-circle"></i> Excellence in Teaching</li>
            <li><i class="fa-solid fa-check-circle"></i> Character Development</li>
            <li><i class="fa-solid fa-check-circle"></i> Modern Facilities</li>
            <li><i class="fa-solid fa-check-circle"></i> Holistic Growth</li>
          </ul>
          <a href="#about" onclick="showPage('about')" class="apply-btn"><i class="fa-solid fa-arrow-right"></i> Learn More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- LATEST NEWS (home preview) -->
  <section style="background:var(--bg);">
    <div class="container text-center">
      <div class="tag"><i class="fa-solid fa-newspaper"></i> Latest News</div>
      <h2 class="sec-title">School News &amp; Updates</h2>
      <p class="sec-sub">Stay informed with the latest happenings at our school.</p>
      <div class="news-grid" id="homeNewsList"></div>
      <a href="#news" onclick="showPage('news')" class="apply-btn" style="margin-top:24px;"><i class="fa-solid fa-newspaper"></i> All News</a>
    </div>
  </section>

  <!-- VIDEOS -->
  <section style="background:#fff;">
    <div class="container text-center">
      <div class="tag"><i class="fa-brands fa-youtube"></i> Videos</div>
      <h2 class="sec-title">School Videos</h2>
      <div class="vid-grid" id="homeVidGrid"></div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: ABOUT ═══ -->
<div id="page-about" class="page">
  <section style="background:#fff;padding-top:60px;">
    <div class="container">
      <div class="tag"><i class="fa-solid fa-bullseye"></i> About Us</div>
      <h1 class="sec-title" id="abt-main-title">About Our School</h1>
      <p class="sec-sub" id="abt-main-desc">We are committed to excellence.</p>
      <div class="avm-grid" id="avmGrid"></div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: ACADEMICS ═══ -->
<div id="page-academics" class="page">
  <section>
    <div class="container text-center">
      <div class="tag"><i class="fa-solid fa-graduation-cap"></i> Academics</div>
      <h1 class="sec-title">Our Academic Programmes</h1>
      <p class="sec-sub">Discover the world-class programmes we offer at every level.</p>
      <div class="acad-grid" id="acadGrid"></div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: GALLERY ═══ -->
<div id="page-gallery" class="page">
  <section>
    <div class="container text-center">
      <div class="tag"><i class="fa-solid fa-images"></i> Gallery</div>
      <h1 class="sec-title">Photo Gallery</h1>
      <p class="sec-sub">Moments captured from our vibrant school life.</p>
      <div class="pub-gal-grid" id="pubGalGrid"></div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: NEWS ═══ -->
<div id="page-news" class="page">
  <section>
    <div class="container text-center">
      <div class="tag"><i class="fa-solid fa-newspaper"></i> News</div>
      <h1 class="sec-title">News &amp; Announcements</h1>
      <p class="sec-sub">Read the latest news from our school community.</p>
      <div class="news-grid" id="allNewsList"></div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: EVENTS ═══ -->
<div id="page-events" class="page">
  <section>
    <div class="container text-center">
      <div class="tag"><i class="fa-solid fa-calendar-days"></i> Events</div>
      <h1 class="sec-title">Upcoming Events</h1>
      <p class="sec-sub">Don't miss what's happening at our school.</p>
      <div id="evList" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;text-align:left;"></div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: TEAM ═══ -->
<div id="page-team" class="page">
  <section>
    <div class="container text-center">
      <div class="tag"><i class="fa-solid fa-people-group"></i> Our Team</div>
      <h1 class="sec-title">Meet Our Team</h1>
      <p class="sec-sub">The dedicated professionals who shape the future of our students.</p>
      <div class="team-grid" id="pubTeamGrid"></div>
    </div>
  </section>
  <!-- JOIN TEAM / STAFF APPS -->
  <section style="background:var(--bg);">
    <div class="container">
      <div class="tag"><i class="fa-solid fa-briefcase"></i> Careers</div>
      <h2 class="sec-title">Join Our Team</h2>
      <p class="sec-sub">Are you passionate about education? Apply to join our team.</p>
      <div style="background:#fff;border-radius:var(--radius);padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
        <div class="pub-fg"><label>Full Name *</label><input id="jt-name" placeholder="John Doe"></div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Email Address *</label><input type="email" id="jt-email" placeholder="john@email.com"></div>
          <div class="pub-fg"><label>Phone Number *</label><input id="jt-phone" placeholder="024 XXX XXXX"></div>
        </div>
        <div class="pub-fg"><label>Position Applying For *</label><input id="jt-pos" placeholder="e.g. Mathematics Teacher"></div>
        <div class="pub-fg"><label>Why do you want to join us?</label><textarea id="jt-why" rows="3" placeholder="Briefly explain your motivation..."></textarea></div>
        <div class="pub-fg"><label>Upload CV (PDF only) *</label><input type="file" id="jt-cv" accept=".pdf"></div>
        <button class="apply-btn" onclick="submitStaffApp()"><i class="fa-solid fa-paper-plane"></i> Submit Application</button>
        <div id="st-msg" style="margin-top:14px;"></div>
      </div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: ADMISSIONS ═══ -->
<div id="page-admissions" class="page">
  <section>
    <div class="container">
      <div class="tag"><i class="fa-solid fa-file-lines"></i> Admissions</div>
      <h1 class="sec-title">Student Admissions</h1>
      <p class="sec-sub">Fill the form below to apply for admission to our school.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:28px;" id="downloadBtns"></div>
      <div style="background:#fff;border-radius:var(--radius);padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
        <h4 style="margin:20px 0 10px; border-bottom:1px solid #e0e6ef; padding-bottom:5px;">1. Child's Details</h4>
        <div class="pub-fg"><label>Name of Child *</label><input id="a-name" placeholder="John Doe"></div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Date of Birth</label><input type="date" id="a-dob"></div>
          <div class="pub-fg"><label>Age</label><input type="number" id="a-age" placeholder="e.g. 5"></div>
        </div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Nationality</label><input id="a-nat" placeholder="e.g. Ghanaian"></div>
          <div class="pub-fg"><label>Hometown</label><input id="a-home" placeholder="Hometown"></div>
        </div>
        <div class="pub-fg"><label>House Address</label><textarea id="a-addr" rows="2" placeholder="Residential Address"></textarea></div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Last School Attended</label><input id="a-last" placeholder="Previous School Name"></div>
          <div class="pub-fg"><label>Class in Last School</label><input id="a-lastclass" placeholder="Previous Class"></div>
        </div>
        <div class="pub-fg"><label>Class to which admission is sought *</label><input id="a-class" placeholder="Applying for Class"></div>
        <div class="pub-fg"><label>How did you hear of the school? (If through friends, state names)</label><input id="a-how" placeholder="Friend, Social Media, etc."></div>
        
        <h4 style="margin:20px 0 10px; border-bottom:1px solid #e0e6ef; padding-bottom:5px;">2. Parents' Details</h4>
        <div class="pub-fg"><label>Name of Father</label><input id="a-father" placeholder="Father's Full Name"></div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Father's Occupation / Profession</label><input id="a-focc" placeholder="Occupation"></div>
          <div class="pub-fg"><label>Place of Work</label><input id="a-fwork" placeholder="Place of Work"></div>
        </div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Father's Phone Number</label><input id="a-ftel" placeholder="Phone Number"></div>
          <div class="pub-fg"><label>Father's Email</label><input type="email" id="a-femail" placeholder="Email Address"></div>
        </div>
        
        <div class="pub-fg" style="margin-top:15px;"><label>Name of Mother</label><input id="a-mother" placeholder="Mother's Full Name"></div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Mother's Occupation / Profession</label><input id="a-mocc" placeholder="Occupation"></div>
          <div class="pub-fg"><label>Place of Work</label><input id="a-mwork" placeholder="Place of Work"></div>
        </div>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Mother's Phone Number</label><input id="a-mtel" placeholder="Phone Number"></div>
          <div class="pub-fg"><label>Mother's Email</label><input type="email" id="a-memail" placeholder="Email Address"></div>
        </div>
        
        <h4 style="margin:20px 0 10px; border-bottom:1px solid #e0e6ef; padding-bottom:5px;">If More Than One Child (Optional)</h4>
        <p class="sec-sub" style="margin-bottom:10px;">Please specify details if applying for additional children.</p>
        <div class="pub-fg"><label>Names, Ages, and Classes seeking admission</label><textarea id="a-siblings" rows="3" placeholder="List siblings here..."></textarea></div>

        <button class="apply-btn" onclick="submitAdmission()"><i class="fa-solid fa-paper-plane"></i> Submit Application</button>
        <div id="adm-msg" style="margin-top:14px;"></div>
      </div>
    </div>
  </section>
</div>

<!-- ═══ PAGE: CONTACT ═══ -->
<div id="page-contact" class="page">
  <section id="contact">
    <div class="container">
      <div class="tag"><i class="fa-solid fa-headset"></i> Contact Us</div>
      <h2 class="sec-title">Get in Touch</h2>
      <p class="sec-sub" style="margin-bottom:30px;">We'd love to hear from you. Reach out through any of the channels below.</p>
      <div class="contact-grid">
        <div>
          <div class="ci">
            <div class="ci-ico"><i class="fa-solid fa-phone"></i></div>
            <div><strong>Phone</strong><span id="cPhone">—</span></div>
          </div>
          <div class="ci">
            <div class="ci-ico"><i class="fa-solid fa-envelope"></i></div>
            <div><strong>Email</strong><span id="cEmail">—</span></div>
          </div>
          <div class="ci">
            <div class="ci-ico"><i class="fa-solid fa-location-dot"></i></div>
            <div><strong>Address</strong><span id="cAddr">—</span></div>
          </div>
          <div class="ci">
            <div class="ci-ico"><i class="fa-regular fa-clock"></i></div>
            <div><strong>Hours</strong><span>Monday – Friday: 8:30AM – 5:00PM</span></div>
          </div>
          <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:20px;" id="socialLinks"></div>
        </div>
        <div class="contact-map-box" id="mapBox">
          <i class="fa-solid fa-location-dot"></i>
          <p id="cAddrMap"></p>
        </div>
      </div>
      
      <div style="margin-top:40px;background:#fff;border-radius:var(--radius);padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
        <h3 style="margin-bottom:20px; font-size: 20px;">Send Us an Enquiry</h3>
        <div class="form-row-pub">
          <div class="pub-fg"><label>Your Name *</label><input id="enq-name" placeholder="E.g. John Doe"></div>
          <div class="pub-fg"><label>Your Email *</label><input type="email" id="enq-email" placeholder="john@email.com"></div>
        </div>
        <div class="pub-fg"><label>Message *</label><textarea id="enq-msg" rows="4" placeholder="How can we help you?"></textarea></div>
        <button class="apply-btn" onclick="submitEnquiry()"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
        <div id="enq-alert" style="margin-top:14px;"></div>
      </div>
      
    </div>
  </section>
</div>

<!-- FOOTER -->
<footer id="siteFooter">
  <div class="footer-top">
    <div class="ft-brand">
      <div class="ft-logo-row">
        <div class="ft-logo-ph" id="ftLogoWrap"><i class="fa-solid fa-school"></i></div>
        <div>
          <div class="ft-school-name" id="ftName">School</div>
          <div class="ft-school-sub">Official Website</div>
        </div>
      </div>
      <p id="ftDesc">Providing quality holistic education that shapes future leaders.</p>
      <div class="ft-social" id="footerSocial"></div>
    </div>
    <div class="ft-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#home" onclick="showPage('home')"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
        <li><a href="#about" onclick="showPage('about')"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
        <li><a href="#academics" onclick="showPage('academics')"><i class="fa-solid fa-chevron-right"></i> Academics</a></li>
        <li><a href="#news" onclick="showPage('news')"><i class="fa-solid fa-chevron-right"></i> News</a></li>
        <li><a href="#events" onclick="showPage('events')"><i class="fa-solid fa-chevron-right"></i> Events</a></li>
        <li><a href="#gallery" onclick="showPage('gallery')"><i class="fa-solid fa-chevron-right"></i> Gallery</a></li>
        <li><a href="#team" onclick="showPage('team')"><i class="fa-solid fa-chevron-right"></i> Our Team</a></li>
        <li><a href="#admissions" onclick="showPage('admissions')"><i class="fa-solid fa-chevron-right"></i> Admissions</a></li>
      </ul>
    </div>
    <div class="ft-col">
      <h4>Programmes</h4>
      <ul id="ftPrograms">
        <li><a href="#academics" onclick="showPage('academics')"><i class="fa-solid fa-chevron-right"></i> Academics</a></li>
      </ul>
    </div>
    <div class="ft-col">
      <h4>Find Us</h4>
      <div class="ft-contact-item"><i class="fa-solid fa-location-dot"></i><span id="ftAddr">—</span></div>
      <div class="ft-contact-item"><i class="fa-solid fa-phone"></i><span id="ftPhone">—</span></div>
      <div class="ft-contact-item"><i class="fa-solid fa-envelope"></i><span id="ftEmail">—</span></div>
      <div class="ft-hours">Monday – Friday<br>8:30AM – 5:00PM</div>
    </div>
  </div>
  <div class="footer-bottom">
    <span id="ftText">© School. All rights reserved.</span>
    <a href="login.php" style="color:rgba(255,255,255,.3);font-size:12px;"><i class="fa-solid fa-lock"></i> Admin</a>
  </div>
</footer>

<!-- NEWS MODAL -->
<div id="newsModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:5000;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;max-width:640px;width:90%;max-height:85vh;overflow-y:auto;padding:32px;position:relative;">
    <button onclick="document.getElementById('newsModal').style.display='none'" style="position:absolute;top:14px;right:14px;background:#f0f0f0;border:none;border-radius:50%;width:34px;height:34px;cursor:pointer;font-size:16px;">✕</button>
    <img id="nm-img" src="" alt="" style="width:100%;border-radius:12px;margin-bottom:20px;display:none;">
    <h2 id="nm-title" style="font-size:22px;font-weight:800;margin-bottom:8px;"></h2>
    <p id="nm-date" style="color:#666;font-size:12px;margin-bottom:16px;"></p>
    <p id="nm-body" style="color:#444;font-size:15px;line-height:1.8;white-space:pre-wrap;"></p>
  </div>
</div>

<script src="assets/public.js"></script>
</body>
</html>
