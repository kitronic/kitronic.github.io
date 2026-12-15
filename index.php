<?php
$d = require __DIR__ . '/data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($d['name']) ?> | <?= htmlspecialchars($d['title']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<div class="bg-glow"></div>

<header class="header">
  <div class="container nav-container">
    <a href="#" class="logo">Kitronic<span>.</span></a>
    <nav class="nav" id="nav">
      <a href="#about">About</a>
      <a href="#projects">Projects</a>
      <a href="#skills">Skills</a>
      <a href="#contact">Contact</a>
      <a href="cv.php" class="nav-cv">CV</a>
    </nav>
    <button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
  </div>
</header>

<section class="hero">
  <div class="container hero-content">

    <div class="hero-photo reveal">
      <div class="photo-ring"></div>
      <img src="<?= htmlspecialchars($d['photo']) ?>" alt="<?= htmlspecialchars($d['name']) ?>" />
    </div>

    <div class="hero-text">
      <div class="hero-badge reveal">
        <span class="dot"></span> <?= htmlspecialchars($d['hero_badge']) ?>
      </div>
      <p class="hero-tag reveal"><?= htmlspecialchars($d['tagline']) ?></p>
      <h1 class="reveal">Hi, I'm <span><?= htmlspecialchars($d['name']) ?></span></h1>
      <p class="hero-desc reveal">
        <?= htmlspecialchars($d['hero_desc']) ?>
        <span class="typewriter" id="typewriter"></span>
      </p>
      <div class="hero-buttons reveal">
        <a href="#projects" class="btn btn-primary">
          <i class="fa-solid fa-briefcase"></i> View Projects
        </a>
        <a href="cv.php" class="btn btn-outline">
          <i class="fa-solid fa-file-lines"></i> View CV
        </a>
      </div>
      <div class="hero-socials reveal">
        <a href="<?= htmlspecialchars($d['github']) ?>" target="_blank"><i class="fa-brands fa-github"></i></a>
        <a href="<?= htmlspecialchars($d['linkedin']) ?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
        <a href="mailto:<?= htmlspecialchars($d['email']) ?>"><i class="fa-solid fa-envelope"></i></a>
        <a href="https://wa.me/<?= htmlspecialchars($d['whatsapp']) ?>" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </div>

  </div>
</section>

<section id="about" class="section">
  <div class="container">
    <h2 class="section-title reveal">About Me</h2>
    <p class="section-text reveal"><?= htmlspecialchars($d['summary']) ?></p>
  </div>
</section>

<section id="projects" class="section section-alt">
  <div class="container">
    <h2 class="section-title reveal">Projects</h2>
    <div class="projects-grid">
      <?php foreach ($d['projects'] as $p): ?>
        <a href="project.php?slug=<?= urlencode($p['slug']) ?>" class="project-card reveal">
          <div class="project-media">
            <img src="<?= htmlspecialchars($p['cover']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" />
            <div class="project-overlay">
              <span><i class="fa-solid fa-arrow-right"></i></span>
            </div>
          </div>
          <div class="project-info">
            <h3><?= htmlspecialchars($p['title']) ?></h3>
            <p><?= htmlspecialchars($p['short']) ?></p>
            <div class="tech-tags">
              <?php foreach ($p['tags'] as $t): ?>
                <span>
                  <?php if (!empty($t['icon'])): ?><i class="<?= htmlspecialchars($t['icon']) ?>"></i><?php endif; ?>
                  <?= htmlspecialchars($t['name']) ?>
                </span>
              <?php endforeach; ?>
            </div>
            <div class="project-links">
              <span class="view-more">View Details <i class="fa-solid fa-arrow-right"></i></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="skills" class="section">
  <div class="container">
    <h2 class="section-title reveal">Skills</h2>
    <div class="skills-grid">
      <?php foreach ($d['skills'] as $s): ?>
        <div class="skill-card reveal">
          <div class="skill-icon"><i class="<?= htmlspecialchars($s['icon']) ?>"></i></div>
          <h4><?= htmlspecialchars($s['title']) ?></h4>
          <p><?= htmlspecialchars($s['items']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="contact" class="section section-alt">
  <div class="container">
    <h2 class="section-title reveal">Contact</h2>
    <p class="section-text reveal">Let's build something great together.</p>
    <div class="contact-grid">
      <a href="mailto:<?= htmlspecialchars($d['email']) ?>" class="contact-item reveal">
        <span class="contact-icon"><i class="fa-solid fa-envelope"></i></span>
        <div><strong>Email</strong><p><?= htmlspecialchars($d['email']) ?></p></div>
      </a>
      <a href="https://wa.me/<?= htmlspecialchars($d['whatsapp']) ?>" target="_blank" class="contact-item reveal">
        <span class="contact-icon"><i class="fa-brands fa-whatsapp"></i></span>
        <div><strong>WhatsApp</strong><p><?= htmlspecialchars($d['phone']) ?></p></div>
      </a>
      <a href="<?= htmlspecialchars($d['linkedin']) ?>" target="_blank" class="contact-item reveal">
        <span class="contact-icon"><i class="fa-brands fa-linkedin-in"></i></span>
        <div><strong>LinkedIn</strong><p>qussai-al-saffoury</p></div>
      </a>
      <a href="<?= htmlspecialchars($d['github']) ?>" target="_blank" class="contact-item reveal">
        <span class="contact-icon"><i class="fa-brands fa-github"></i></span>
        <div><strong>GitHub</strong><p>kitronic</p></div>
      </a>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="container">
    <p>© <span id="year"></span> <?= htmlspecialchars($d['name']) ?>. All rights reserved.</p>
  </div>
</footer>

<script>
  window.TYPEWRITER_WORDS = <?= json_encode($d['typewriter']) ?>;
</script>
<script src="script.js"></script>
</body>
</html>