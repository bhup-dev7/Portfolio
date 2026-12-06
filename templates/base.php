<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($pageTitle ?? 'Bhupendra Neupane — Health Informatics & Digital Health') ?></title>
  <meta name="description" content="<?= e($pageDescription ?? 'Bhupendra Neupane combines clinical training, health informatics, data analysis, and software development to build practical digital-health solutions.') ?>">
  <meta name="theme-color" content="#183b30">
  <link rel="canonical" href="<?= e($siteUrl . strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?')) ?>">
  <link rel="icon" type="image/png" href="/assets/img/footer-photo.png">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($pageTitle ?? 'Bhupendra Neupane') ?>">
  <meta property="og:description" content="<?= e($pageDescription ?? '') ?>">
  <meta property="og:image" content="<?= e($socialPreview) ?>">
  <link rel="stylesheet" href="/assets/css/style.css?v=3">
  <script>document.documentElement.className='js'</script>
</head>
<body class="page-<?= e($activePage ?? '') ?>">
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <nav class="nav nav-home" aria-label="Primary">
      <div class="nav-brand" aria-label="Bhupendra Neupane"><img class="nav-brand-photo" src="/media/site/header-profile.jpeg" width="40" height="40" alt=""><span class="nav-brand-text"><strong>Bhupendra Neupane</strong><small class="header-availability">Available for data analysis &amp; health-tech collaborations</small></span></div>
      <button class="menu-toggle" aria-expanded="false" aria-controls="primary-nav-links" aria-label="Open navigation">Menu</button>
      <div class="nav-links" id="primary-nav-links">
        <div class="sidebar-heading">
          <img class="sidebar-avatar" src="<?= e($sidebarPhoto) ?>" width="42" height="42" alt="Bhupendra Neupane">
          <span>Bhupendra Neupane</span>
          <button class="sidebar-close" type="button" aria-label="Close navigation">×</button>
        </div>
        <a href="/" <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>>Home</a>
        <?php if (($contentCounts['experience'] ?? 0) > 0): ?><a href="/experience/" <?= $activePage === 'experience' ? 'aria-current="page"' : '' ?>>Experience</a><?php endif ?>
        <?php if (($contentCounts['research'] ?? 0) > 0): ?><a href="/research/" <?= $activePage === 'research' ? 'aria-current="page"' : '' ?>>Research</a><?php endif ?>
        <a class="header-resume-link" href="/resume/" <?= $activePage === 'resume' ? 'aria-current="page"' : '' ?>>Resume</a>
      </div>
    </nav>
  </header>
  <button class="sidebar-backdrop" type="button" aria-label="Close navigation"></button>
  <main id="main"><?php require $contentTemplate ?></main>
  <footer class="site-footer"><div class="profile-column footer-simple"><p>© <?= date('Y') ?> Bhupendra Neupane</p><nav class="footer-socials" aria-label="Footer profile links"><a href="mailto:bhupendra9864@gmail.com" aria-label="Email Bhupendra"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 5.5h17v13h-17v-13Zm.7.8 7.8 6 7.8-6M4 17.7l5.3-4.5m10.7 4.5-5.3-4.5"/></svg></a><a href="https://www.linkedin.com/in/bhupendraneupane" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.2 8.4H2.8v9.8h2.4V8.4ZM4 3.6a1.4 1.4 0 1 0 0 2.8 1.4 1.4 0 0 0 0-2.8ZM8.2 8.4h2.3v1.34h.03c.32-.6 1.1-1.55 2.66-1.55 2.84 0 3.37 1.87 3.37 4.3v5.7h-2.4v-5.05c0-1.2-.02-2.74-1.67-2.74-1.67 0-1.93 1.3-1.93 2.65v5.14H8.2V8.4Z"/></svg></a><a href="https://github.com/bhup-dev7" target="_blank" rel="noopener" aria-label="GitHub"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5a9.5 9.5 0 0 0-3 18.52c.48.09.65-.2.65-.46v-1.68c-2.64.57-3.2-1.12-3.2-1.12-.44-1.1-1.07-1.4-1.07-1.4-.86-.59.07-.58.07-.58.95.07 1.45.98 1.45.98.85 1.45 2.22 1.03 2.76.79.09-.61.33-1.03.6-1.27-2.1-.24-4.3-1.05-4.3-4.68 0-1.03.37-1.87.98-2.53-.1-.24-.42-1.2.1-2.5 0 0 .8-.26 2.62.97A9.1 9.1 0 0 1 12 7.2c.8 0 1.6.11 2.34.33 1.82-1.23 2.62-.97 2.62-.97.52 1.3.2 2.26.1 2.5.61.66.98 1.5.98 2.53 0 3.64-2.2 4.44-4.31 4.68.34.29.64.86.64 1.74v2.55c0 .26.17.56.66.46A9.5 9.5 0 0 0 12 2.5Z"/></svg></a></nav></div></footer>
  <script src="/assets/js/main.js?v=3" defer></script>
</body>
</html>
