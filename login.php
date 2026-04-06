<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — School Website</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
  min-height: 100vh;
  background: #0f172a;
  display: flex; align-items: center; justify-content: center;
  position: relative; overflow: hidden;
}
body::before, body::after {
  content: ''; position: absolute; border-radius: 50%;
  filter: blur(80px); opacity: 0.35; animation: drift 8s ease-in-out infinite alternate;
}
body::before { width: 500px; height: 500px; background: #1a73e8; top: -100px; left: -100px; }
body::after  { width: 400px; height: 400px; background: #7c3aed; bottom: -80px; right: -80px; animation-delay: -4s; }
@keyframes drift { from { transform: translate(0,0) scale(1); } to { transform: translate(40px,30px) scale(1.08); } }

.card {
  position: relative; z-index: 10;
  background: rgba(255,255,255,0.04);
  backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 24px; padding: 52px 44px;
  width: 100%; max-width: 440px;
  box-shadow: 0 32px 80px rgba(0,0,0,0.5);
}
.logo-ring {
  width: 72px; height: 72px; border-radius: 20px;
  background: linear-gradient(135deg, #1a73e8, #7c3aed);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 24px; box-shadow: 0 8px 32px rgba(26,115,232,0.4);
}
.logo-ring i { font-size: 28px; color: #fff; }
h1 { font-size: 26px; font-weight: 800; color: #fff; text-align: center; margin-bottom: 6px; letter-spacing: -0.5px; }
.sub { color: rgba(255,255,255,0.45); font-size: 14px; text-align: center; margin-bottom: 36px; }
.form-group { margin-bottom: 18px; }
label { display: block; font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.55); margin-bottom: 8px; letter-spacing: 0.5px; text-transform: uppercase; }
.input-wrap { position: relative; }
.input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.3); font-size: 15px; pointer-events: none; }
input[type="password"] {
  width: 100%; padding: 13px 14px 13px 42px;
  background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);
  border-radius: 12px; font-size: 15px; color: #fff;
  outline: none; transition: all 0.2s; font-family: inherit;
}
input[type="password"]::placeholder { color: rgba(255,255,255,0.25); }
input[type="password"]:focus { border-color: #1a73e8; background: rgba(26,115,232,0.1); box-shadow: 0 0 0 3px rgba(26,115,232,0.2); }
.toggle-pw {
  position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
  color: rgba(255,255,255,0.3); cursor: pointer; font-size: 15px;
  background: none; border: none; padding: 0;
}
.toggle-pw:hover { color: rgba(255,255,255,0.7); }
button.signin {
  width: 100%; padding: 15px;
  background: linear-gradient(135deg, #1a73e8 0%, #1557b0 100%);
  color: #fff; border: none; border-radius: 12px;
  font-size: 15px; font-weight: 700; cursor: pointer;
  transition: all 0.2s; margin-top: 8px;
  display: flex; align-items: center; justify-content: center; gap: 10px;
  box-shadow: 0 4px 20px rgba(26,115,232,0.4);
}
button.signin:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(26,115,232,0.5); }
button.signin:disabled { opacity: 0.55; cursor: not-allowed; transform: none; }
.spinner-sm { width: 18px; height: 18px; border: 2px solid rgba(255,255,255,0.3); border-top-color: #fff; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
.error-box {
  display: none; margin-top: 14px;
  background: rgba(220,38,38,0.15); border: 1px solid rgba(220,38,38,0.35);
  color: #fca5a5; padding: 11px 14px; border-radius: 10px; font-size: 13px;
  align-items: center; gap: 8px;
}
.error-box.show { display: flex; }
.footer-note { margin-top: 28px; font-size: 12px; color: rgba(255,255,255,0.2); text-align: center; }
</style>
</head>
<body>
<div class="card">
  <div class="logo-ring"><i class="fa-solid fa-shield-halved"></i></div>
  <h1>Admin Portal</h1>
  <p class="sub">School Website Management System</p>

  <div class="form-group">
    <label>Password</label>
    <div class="input-wrap">
      <i class="fa-solid fa-lock"></i>
      <input type="password" id="password" placeholder="Enter admin password" autocomplete="current-password">
      <button class="toggle-pw" onclick="togglePw()" tabindex="-1" type="button">
        <i class="fa-solid fa-eye" id="eyeIcon"></i>
      </button>
    </div>
  </div>

  <button class="signin" id="loginBtn" onclick="login()" type="button">
    <i class="fa-solid fa-right-to-bracket"></i>
    <span id="btnText">Sign In</span>
  </button>

  <div class="error-box" id="errorMsg">
    <i class="fa-solid fa-circle-exclamation"></i>
    <span id="errorText">Invalid credentials</span>
  </div>

  <p class="footer-note"><i class="fa-solid fa-lock" style="margin-right:4px;"></i>Restricted access — authorized personnel only</p>
</div>

<script>
  function login() {
    var btn      = document.getElementById('loginBtn');
    var password = document.getElementById('password').value.trim();
    if (!password) { showError('Please enter your password.'); return; }
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner-sm"></div><span>Signing in…</span>';
    hideError();

    fetch('api/auth.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'action=login&password=' + encodeURIComponent(password)
    })
    .then(r => r.json())
    .then(result => {
      if (result.success) {
        localStorage.setItem('adminToken', result.token);
        window.location.href = 'dashboard.php';
      } else {
        resetBtn();
        showError(result.error || 'Invalid password. Please try again.');
      }
    })
    .catch(() => { resetBtn(); showError('Connection error — please try again.'); });
  }

  function resetBtn() {
    var btn = document.getElementById('loginBtn');
    btn.disabled = false;
    btn.innerHTML = '<i class="fa-solid fa-right-to-bracket"></i><span>Sign In</span>';
  }
  function showError(msg) { document.getElementById('errorText').textContent = msg; document.getElementById('errorMsg').classList.add('show'); }
  function hideError() { document.getElementById('errorMsg').classList.remove('show'); }
  function togglePw() {
    var inp = document.getElementById('password');
    var ico = document.getElementById('eyeIcon');
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'fa-solid fa-eye-slash'; }
    else { inp.type = 'password'; ico.className = 'fa-solid fa-eye'; }
  }
  document.getElementById('password').addEventListener('keypress', function(e) { if (e.key === 'Enter') login(); });

  // If already logged in, go straight to dashboard
  var existingToken = localStorage.getItem('adminToken');
  if (existingToken) {
    fetch('api/auth.php?action=check&token=' + existingToken)
      .then(r => r.json())
      .then(d => { if (d.valid) window.location.href = 'dashboard.php'; });
  }
</script>
</body>
</html>
