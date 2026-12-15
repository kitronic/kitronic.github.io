<?php
$d = require __DIR__ . '/data.php';

$slug = $_GET['slug'] ?? '';
$project = null;

foreach ($d['projects'] as $p) {
  if ($p['slug'] === $slug) {
    $project = $p;
    break;
  }
}

if (!$project) {
  http_response_code(404);
  echo "<h1>Project not found</h1><p><a href='index.php'>Go back</a></p>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($project['title']) ?> | <?= htmlspecialchars($d['name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />
</head>

<body>

  <div class="bg-glow"></div>

  <header class="header">
    <div class="container nav-container">
      <a href="index.php" class="logo">Kitronic<span>.</span></a>
      <nav class="nav" id="nav">
        <a href="index.php#about">About</a>
        <a href="index.php#projects">Projects</a>
        <a href="index.php#skills">Skills</a>
        <a href="index.php#contact">Contact</a>
        <a href="cv.php" class="nav-cv">CV</a>
      </nav>
      <button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
    </div>
  </header>

  <section class="section project-page">
    <div class="container">

      <a href="index.php#projects" class="back-link"><i class="fa-solid fa-arrow-left"></i> Back to Projects</a>

      <h1 class="project-title reveal"><?= htmlspecialchars($project['title']) ?></h1>
      <p class="project-desc reveal"><?= htmlspecialchars($project['description']) ?></p>

      <div class="tech-tags reveal">
        <?php foreach ($project['tags'] as $t): ?>
          <span>
            <?php if (!empty($t['icon'])): ?><i class="<?= htmlspecialchars($t['icon']) ?>"></i><?php endif; ?>
            <?= htmlspecialchars($t['name']) ?>
          </span>
        <?php endforeach; ?>
      </div>

      <!-- Gallery -->
      <?php if (!empty($project['gallery'])): ?>
        <div class="project-gallery reveal">
          <?php foreach ($project['gallery'] as $i => $img): ?>
            <img
              src="<?= htmlspecialchars($img) ?>"
              alt="<?= htmlspecialchars($project['title']) ?> screenshot <?= $i + 1 ?>"
              class="lightbox-img"
              loading="lazy" />
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Lightbox -->
      <div class="lightbox" id="lightbox">
        <button class="lightbox-close" id="lightboxClose" aria-label="Close">
          <i class="fa-solid fa-xmark"></i>
        </button>
        <button class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous">
          <i class="fa-solid fa-chevron-left"></i>
        </button>
        <img src="" alt="" class="lightbox-img-view" id="lightboxImage" />
        <button class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>

      <?php if (!empty($project['video'])): ?>
        <div class="project-video reveal">
          <iframe src="<?= htmlspecialchars($project['video']) ?>" title="Project Video" allowfullscreen></iframe>
        </div>
      <?php endif; ?>

      <?php if (!empty($project['story'])): ?>
        <div class="project-story reveal">
          <h2><i class="fa-solid fa-book-open"></i> Story</h2>
          <p><?= htmlspecialchars($project['story']) ?></p>
        </div>
      <?php endif; ?>

      <?php if (!empty($project['features'])): ?>
        <div class="project-features reveal">
          <h2><i class="fa-solid fa-star"></i> Features</h2>
          <ul>
            <?php foreach ($project['features'] as $f): ?>
              <li><i class="fa-solid fa-check"></i> <?= htmlspecialchars($f) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!empty($project['links'])): ?>
        <div class="project-links-bottom reveal">
          <?php foreach ($project['links'] as $l): ?>
            <?php if (!empty($l['url'])): ?>
              <a href="<?= htmlspecialchars($l['url']) ?>" target="_blank" class="btn btn-primary">
                <i class="<?= htmlspecialchars($l['icon']) ?>"></i> <?= htmlspecialchars($l['label']) ?>
              </a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div>
  </section>

  <footer class="footer">
    <div class="container">
      <p>© <span id="year"></span> <?= htmlspecialchars($d['name']) ?>. All rights reserved.</p>
    </div>
  </footer>

  <script src="script.js"></script>
</body>

</html>