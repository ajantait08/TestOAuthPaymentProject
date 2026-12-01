<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#10302F; --ink-2:#184845; --amber:#F2B544;
    --paper:#FFFFFF; --mist:#F3F6F6; --text:#14211F; --muted:#5B6B69;
    --line:#DCE4E3; --danger:#B3261E; --danger-bg:#FCEDEC;
  }
  *{box-sizing:border-box;margin:0}
  html,body{height:100%}
  body{font-family:'Instrument Sans',system-ui,sans-serif;color:var(--text);background:var(--paper);display:grid;grid-template-columns:1.05fr 1fr}

  /* Brand panel */
  .brand{background:var(--ink);color:#fff;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:48px 56px}
  .brand::before,.brand::after{content:"";position:absolute;border-radius:50%}
  .brand::before{width:520px;height:520px;right:-180px;bottom:-200px;background:var(--ink-2)}
  .brand::after{width:220px;height:220px;right:90px;bottom:120px;border:2px solid var(--amber)}
  .logo{display:flex;align-items:center;gap:12px;font-weight:600;font-size:18px;position:relative;z-index:1}
  .logo i{width:32px;height:32px;border-radius:9px;background:var(--amber);display:grid;place-items:center;color:var(--ink);font-style:normal;font-weight:700}
  .brand h2{font-family:'Fraunces',serif;font-weight:600;font-size:clamp(32px,3.6vw,48px);line-height:1.1;max-width:14ch;position:relative;z-index:1}
  .brand p{margin-top:16px;color:#B9CFCC;max-width:36ch;line-height:1.55;position:relative;z-index:1}
  .brand small{color:#86A3A0;position:relative;z-index:1}

  /* Form panel */
  main{display:grid;place-items:center;padding:40px 24px}
  .card{width:100%;max-width:380px}
  h1{font-family:'Fraunces',serif;font-weight:600;font-size:34px;letter-spacing:-.01em}
  .sub{margin:10px 0 32px;color:var(--muted);line-height:1.5}
  .alert{background:var(--danger-bg);color:var(--danger);border-radius:10px;padding:12px 14px;font-size:14px;line-height:1.4;margin-bottom:20px}

  .g-btn{display:flex;align-items:center;justify-content:center;gap:12px;width:100%;height:52px;border:1px solid var(--line);border-radius:12px;background:#fff;color:var(--text);font:600 16px 'Instrument Sans',sans-serif;text-decoration:none;transition:background .15s,border-color .15s}
  .g-btn:hover{background:var(--mist);border-color:#BFCDCB}
  .g-btn:focus-visible{outline:3px solid var(--amber);outline-offset:2px}
  .g-btn svg{width:20px;height:20px}
  .legal{margin-top:28px;font-size:13px;color:var(--muted);line-height:1.5}
  .legal a{color:var(--ink);text-underline-offset:2px}

  @media (max-width:860px){ body{grid-template-columns:1fr} .brand{display:none} }
</style>
</head>
<body>
  <aside class="brand">
    <div class="logo"><i>A</i> Your App</div>
    <div>
      <p>Sign in with your Google account to see your projects, tasks and recent activity.</p>
    </div>
    <small>&copy; <?= date('Y') ?> Your Company</small>
  </aside>

  <main>
    <div class="card">
      <h1>Sign in</h1>
      <p class="sub">Use your Google account to continue.</p>

      <?php if (!empty($error)): ?>
        <div class="alert" role="alert"><?= html_escape($error) ?></div>
      <?php endif; ?>

      <?php if ($this->session->flashdata('status')): ?>
        <div class="alert" role="alert"><?= html_escape($this->session->flashdata('status')) ?></div>
      <?php endif; ?>

      <a class="g-btn" href="<?php echo base_url('index.php/home/google_login'); ?>">
        <svg viewBox="0 0 48 48" aria-hidden="true">
          <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
          <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
          <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
          <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Continue with Google
      </a>

      <p class="legal">By continuing, you agree to our <a href="#">Terms</a> and <a href="#">Privacy Policy</a>.</p>
    </div>
  </main>
</body>
</html>
