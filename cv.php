<?php
$d = require __DIR__ . '/data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CV — <?= htmlspecialchars($d['name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background: #f1f5f9; color: #111; line-height: 1.6; padding: 30px 16px; }
    .cv-container { max-width: 850px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    .cv-header h1 { font-size: 30px; margin-bottom: 4px; }
    .cv-header .title { color: #0284c7; font-weight: 600; margin-bottom: 10px; }
    .cv-header .contact { font-size: 13px; color: #444; line-height: 1.8; }
    .cv-header .contact a { color: #0284c7; text-decoration: none; }
    .cv-section { margin-top: 28px; }
    .cv-section h2 { font-size: 15px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #0284c7; padding-bottom: 4px; margin-bottom: 12px; color: #0284c7; }
    .cv-item { margin-bottom: 16px; }
    .cv-item h3 { font-size: 15px; margin-bottom: 2px; }
    .cv-item .meta { font-size: 12px; color: #666; margin-bottom: 6px; }
    .cv-item ul { padding-left: 18px; font-size: 13px; line-height: 1.7; }
    .cv-tags span { display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 11px; padding: 2px 8px; border-radius: 4px; margin: 2px 4px 2px 0; }
    .btn-row { display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap; }
    .btn { padding: 10px 22px; border-radius: 8px; text-decoration: none; font-weight: 600; border: none; cursor: pointer; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; }
    .btn-primary { background: #0284c7; color: #fff; }
    .btn-primary:hover { background: #0369a1; }
    .btn-outline { background: #fff; border: 1px solid #cbd5e1; color: #111; }
    .btn-outline:hover { border-color: #0284c7; color: #0284c7; }
    @media print {
      body { background: #fff; padding: 0; }
      .cv-container { box-shadow: none; margin: 0; padding: 0; max-width: 100%; }
      .btn-row { display: none !important; }
    }
  </style>
</head>
<body>

<div class="cv-container">

  <div class="cv-header">
    <h1><?= htmlspecialchars($d['name']) ?></h1>
    <div class="title"><?= htmlspecialchars($d['title']) ?></div>
    <div class="contact">
      📧 <?= htmlspecialchars($d['email']) ?> &nbsp;|&nbsp;
      📱 <?= htmlspecialchars($d['phone']) ?> &nbsp;|&nbsp;
      🌐 <?= htmlspecialchars($d['website']) ?><br>
      💼 <a href="<?= htmlspecialchars($d['linkedin']) ?>" target="_blank">LinkedIn</a> &nbsp;|&nbsp;
      🐙 <a href="<?= htmlspecialchars($d['github']) ?>" target="_blank">GitHub</a>
    </div>
  </div>

  <div class="cv-section">
    <h2>Professional Summary</h2>
    <p style="font-size:13px; line-height:1.7;"><?= htmlspecialchars($d['summary']) ?></p>
  </div>

  <div class="cv-section">
    <h2>Experience</h2>
    <?php foreach ($d['experience'] as $exp): ?>
      <div class="cv-item">
        <h3><?= htmlspecialchars($exp['role']) ?></h3>
        <div class="meta"><?= htmlspecialchars($exp['company']) ?> — <?= htmlspecialchars($exp['location']) ?> | <?= htmlspecialchars($exp['start']) ?> – <?= htmlspecialchars($exp['end']) ?></div>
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
    <?php foreach ($d['projects'] as $p): ?>
      <div class="cv-item">
        <h3><?= htmlspecialchars($p['title']) ?></h3>
        <p style="font-size:13px;"><?= htmlspecialchars($p['description']) ?></p>
        <div class="cv-tags">
          <?php foreach ($p['tags'] as $t): ?><span><?= htmlspecialchars($t['name']) ?></span><?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cv-section">
    <h2>Skills</h2>
    <?php foreach ($d['skills'] as $s): ?>
      <div class="cv-item">
        <strong style="font-size:13px;"><?= htmlspecialchars($s['title']) ?>:</strong>
        <span style="font-size:13px;"><?= htmlspecialchars($s['items']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cv-section">
    <h2>Education</h2>
    <?php foreach ($d['education'] as $e): ?>
      <div class="cv-item">
        <h3><?= htmlspecialchars($e['degree']) ?></h3>
        <div class="meta"><?= htmlspecialchars($e['school']) ?> — <?= htmlspecialchars($e['location']) ?> | <?= htmlspecialchars($e['start']) ?> – <?= htmlspecialchars($e['end']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="cv-section">
    <h2>Languages</h2>
    <?php foreach ($d['languages'] as $lang => $level): ?>
      <div style="font-size:13px;"><?= htmlspecialchars($lang) ?> — <?= htmlspecialchars($level) ?></div>
    <?php endforeach; ?>
  </div>

  <div class="btn-row">
    <a href="download-cv.php" class="btn btn-primary">⬇ Download PDF</a>
    <a href="index.php" class="btn btn-outline">← Back to Portfolio</a>
  </div>

</div>

</body>
</html>