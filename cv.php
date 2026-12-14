<?php
$cv = require __DIR__ . '/data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($cv['name']) ?> — CV</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    /* تنسيقات CV خاصة */
    .cv-container { max-width: 850px; margin: 40px auto; background: #fff; color: #111; padding: 40px; border-radius: 12px; }
    .cv-header h1 { font-size: 30px; margin-bottom: 4px; }
    .cv-header .title { color: #0284c7; font-weight: 600; margin-bottom: 10px; }
    .cv-header .contact { font-size: 13px; color: #444; line-height: 1.8; }
    .cv-section { margin-top: 28px; }
    .cv-section h2 { font-size: 16px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #0284c7; padding-bottom: 4px; margin-bottom: 12px; color: #0284c7; }
    .cv-item { margin-bottom: 16px; }
    .cv-item h3 { font-size: 15px; margin-bottom: 2px; }
    .cv-item .meta { font-size: 12px; color: #666; margin-bottom: 6px; }
    .cv-item ul { padding-left: 18px; font-size: 13px; line-height: 1.7; }
    .cv-tags span { display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 11px; padding: 2px 8px; border-radius: 4px; margin: 2px 4px 2px 0; }
    .download-btn { display:inline-block; margin-top: 24px; background:#0284c7; color:#fff; padding:10px 22px; border-radius:8px; text-decoration:none; font-weight:600; }
    @media print {
      .download-btn, header, footer { display: none !important; }
      .cv-container { box-shadow: none; margin: 0; }
    }
  </style>
</head>
<body>

<header class="header">
  <div class="container nav-container">
    <a href="index.php" class="logo">Kitronic<span>.</span></a>
  </div>
</header>

<div class="cv-container">

  <div class="cv-header">
    <h1><?= htmlspecialchars($cv['name']) ?></h1>
    <div class="title"><?= htmlspecialchars($cv['title']) ?></div>
    <div class="contact">
      📧 <?= htmlspecialchars($cv['email']) ?> &nbsp;|&nbsp;
      📱 <?= htmlspecialchars($cv['phone']) ?> &nbsp;|&nbsp;
      🌐 <?= htmlspecialchars($cv['website']) ?><br>
      💼 LinkedIn &nbsp;|&nbsp; 🐙 GitHub
    </div>
  </div>

  <div class="cv-section">
    <h2>Professional Summary</h2>
    <p style="font-size:13px; line-height:1.7;"><?= htmlspecialchars($cv['summary']) ?></p>
  </div>

  <div class="cv-section">
    <h2>Experience</h2>
    <?php foreach ($cv['experience'] as $exp): ?>
      <div class="cv-item">
        <h3><?= htmlspecialchars($exp['role']) ?></h3>
        <div class="meta"><?= htmlspecialchars($exp['company']) ?> — <?= htmlspecialchars($exp['location']) ?> | <?= $exp['start'] ?> – <?= $exp['end'] ?></div>
        <ul>
          <?php foreach ($exp['bullets'] as $b): ?>
            <li><?= htmlspecialchars($b) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cv-section">
    <h2>Projects</h2>
    <?php foreach ($cv['projects'] as $p): ?>
      <div class="cv-item">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <p style="font-size:13px;"><?= htmlspecialchars($p['description']) ?></p>
        <div class="cv-tags">
          <?php foreach ($p['tech'] as $t): ?><span><?= htmlspecialchars($t) ?></span><?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cv-section">
    <h2>Skills</h2>
    <?php foreach ($cv['skills'] as $group => $items): ?>
      <div class="cv-item">
        <strong style="font-size:13px;"><?= htmlspecialchars($group) ?>:</strong>
        <span style="font-size:13px;"><?= htmlspecialchars(implode(', ', $items)) ?></span>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cv-section">
    <h2>Education</h2>
    <?php foreach ($cv['education'] as $e): ?>
      <div class="cv-item">
        <h3><?= htmlspecialchars($e['degree']) ?></h3>
        <div class="meta"><?= htmlspecialchars($e['school']) ?> — <?= htmlspecialchars($e['location']) ?> | <?= $e['start'] ?> – <?= $e['end'] ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cv-section">
    <h2>Languages</h2>
    <?php foreach ($cv['languages'] as $lang => $level): ?>
      <div style="font-size:13px;"><?= htmlspecialchars($lang) ?> — <?= htmlspecialchars($level) ?></div>
    <?php endforeach; ?>
  </div>

  <a href="download-cv.php" class="download-btn">⬇ Download CV (PDF)</a>

</div>

<script src="script.js"></script>
</body>
</html>