<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= html_escape($title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<style>
  :root{--ink:#10302F;--ink-2:#184845;--amber:#F2B544;--mist:#F3F6F6;--text:#14211F;--muted:#5B6B69;--line:#DCE4E3}
  *{box-sizing:border-box;margin:0}
  body{font-family:'Instrument Sans',system-ui,sans-serif;color:var(--text);background:var(--mist);min-height:100vh;display:grid;grid-template-columns:250px 1fr}

  /* Sidebar */
  .side{background:var(--ink);color:#fff;display:flex;flex-direction:column;padding:28px 18px;position:sticky;top:0;height:100vh}
  .logo{display:flex;align-items:center;gap:12px;font-weight:600;font-size:18px;padding:0 10px 28px}
  .logo i{width:32px;height:32px;border-radius:9px;background:var(--amber);display:grid;place-items:center;color:var(--ink);font-style:normal;font-weight:700}
  .nav a{display:flex;align-items:center;gap:12px;padding:12px 14px;margin-bottom:4px;border-radius:10px;color:#B9CFCC;text-decoration:none;font-weight:500;transition:background .15s,color .15s}
  .nav a:hover{background:var(--ink-2);color:#fff}
  .nav a.active{background:var(--ink-2);color:#fff;box-shadow:inset 3px 0 0 var(--amber)}
  .nav a:focus-visible,.signout:focus-visible{outline:3px solid var(--amber);outline-offset:2px}
  .nav svg{width:20px;height:20px;flex-shrink:0}
  .signout{margin-top:auto;display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;color:#B9CFCC;text-decoration:none;font-weight:500}
  .signout:hover{background:var(--ink-2);color:#fff}
  .signout svg{width:20px;height:20px}

  /* Content */
  .content{display:flex;flex-direction:column;min-width:0}
  .top{display:flex;justify-content:flex-end;align-items:center;gap:12px;padding:16px 32px;background:#fff;border-bottom:1px solid var(--line)}
  .top img,.avatar{width:38px;height:38px;border-radius:50%;object-fit:cover;background:var(--amber);display:grid;place-items:center;font-weight:600;color:var(--ink)}
  .top .who{line-height:1.25;text-align:right}
  .top .who strong{display:block;font-size:14px}
  .top .who span{font-size:13px;color:var(--muted)}
  main{padding:36px 32px;max-width:900px}
  h1{font-family:'Fraunces',serif;font-weight:600;font-size:32px;letter-spacing:-.01em}
  .lead{margin:8px 0 28px;color:var(--muted)}
  .panel{background:#fff;border:1px solid var(--line);border-radius:14px;padding:24px}
  dl{display:grid;grid-template-columns:140px 1fr;gap:14px 16px}
  dt{color:var(--muted)} dd{font-weight:500;word-break:break-all}

  @media (max-width:760px){
    body{grid-template-columns:1fr}
    .side{position:static;height:auto;flex-direction:row;align-items:center;flex-wrap:wrap;padding:12px}
    .logo{padding:0 12px 0 4px}
    .nav{display:flex;gap:4px}
    .nav a{margin:0;padding:10px 12px}
    .signout{margin:0 0 0 auto;padding:10px 12px}
    .top .who{display:none}
    main{padding:24px 16px}
    dl{grid-template-columns:1fr;gap:4px 0} dd{margin-bottom:10px}
  }
</style>
</head>
<body>
<aside class="side">
  <div class="logo"><i>A</i> Your App</div>
  <nav class="nav">
    <a href="<?= site_url('home/dashboard') ?>" class="<?= $active === 'dashboard' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
      Dashboard
    </a>
    <!-- <a href="<?= site_url('home/profile') ?>" class="<?= $active === 'profile' ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
      Profile
    </a> -->
  </nav>
  <a class="signout" href="<?= site_url('home/logout') ?>">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
    Sign out
  </a>
</aside>

<div class="content">
  <header class="top">
    <div class="who"><strong><?= html_escape($user['name']) ?></strong><span><?= html_escape($user['email']) ?></span></div>
    <?php if (!empty($user['picture'])): ?>
      <img src="<?= html_escape($user['picture']) ?>" alt="" referrerpolicy="no-referrer">
    <?php else: ?>
      <div class="avatar"><?= html_escape(strtoupper(substr($user['name'] ?: $user['email'], 0, 1))) ?></div>
    <?php endif; ?>
  </header>
  <main>
