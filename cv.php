<?php
$d = require __DIR__ . '/data.php';

$phoneHref = 'tel:' . preg_replace('/[^\d+]/', '', $d['phone'] ?? '');
$emailHref = 'mailto:' . ($d['email'] ?? '');
$website = $d['website'] ?? '';
$linkedin = $d['linkedin'] ?? '';
$github = $d['github'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CV — <?= htmlspecialchars($d['name']) ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --ink: #0f172a;
      --muted: #64748b;
      --accent: #0284c7;
      --accent-2: #0369a1;
      --line: #e2e8f0;
      --bg: #f1f5f9;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg);
      color: var(--ink);
      line-height: 1.6;
      padding: 32px 16px;
    }

    .sheet {
      max-width: 920px;
      margin: 0 auto;
      background: #fff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(15, 23, 42, 0.15);
    }

    /* Header */
    .cv-header {
      background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
      color: #fff;
      padding: 42px 48px;
      display: flex;
      gap: 28px;
      align-items: center;
      flex-wrap: wrap;
    }

    .cv-photo {
      width: 112px;
      height: 112px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.5);
      flex-shrink: 0;
    }

    .cv-head-text {
      flex: 1;
      min-width: 260px;
    }

    .cv-head-text h1 {
      font-size: 32px;
      font-weight: 900;
      letter-spacing: -0.5px;
      margin-bottom: 4px;
    }

    .cv-head-text .role {
      color: #7dd3fc;
      font-weight: 600;
      font-size: 15px;
      margin-bottom: 14px;
    }

    .cv-contact {
      display: flex;
      flex-wrap: wrap;
      gap: 8px 18px;
      font-size: 12.5px;
      color: #cbd5e1;
    }

    .cv-contact a {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: #cbd5e1;
      text-decoration: none;
      border-bottom: 1px solid transparent;
      transition: color 0.15s ease, border-color 0.15s ease;
    }

    .cv-contact a:hover {
      color: #fff;
      border-bottom-color: #7dd3fc;
    }

    .cv-contact i {
      color: #7dd3fc;
    }

    /* Body */
    .cv-body {
      padding: 40px 48px 48px;
    }

    .cv-section {
      margin-bottom: 32px;
    }

    .cv-section>h2 {
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.4px;
      color: var(--accent);
      padding-bottom: 8px;
      border-bottom: 2px solid var(--line);
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .cv-summary {
      font-size: 14px;
      line-height: 1.8;
      color: #334155;
    }

    /* Experience */
    .job {
      position: relative;
      padding-left: 22px;
      margin-bottom: 22px;
      padding-bottom: 20px;
      border-bottom: 1px dashed var(--line);
    }

    .job:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }

    .job::before {
      content: "";
      position: absolute;
      left: 0;
      top: 6px;
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: var(--accent);
      box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15);
    }

    .job-head {
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 4px 12px;
      margin-bottom: 4px;
    }

    .job-head h3 {
      font-size: 15.5px;
      font-weight: 700;
    }

    .job-head .date {
      font-size: 12px;
      font-weight: 600;
      color: var(--accent);
      background: #e0f2fe;
      padding: 2px 10px;
      border-radius: 999px;
      height: fit-content;
    }

    .job-company {
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 10px;
    }

    .job-company i {
      color: var(--accent);
      font-size: 11px;
      margin-right: 4px;
    }

    .job ul {
      list-style: none;
      display: grid;
      gap: 6px;
    }

    .job li {
      font-size: 13px;
      color: #334155;
      padding-left: 18px;
      position: relative;
      line-height: 1.6;
    }

    .job li::before {
      content: "▸";
      position: absolute;
      left: 0;
      color: var(--accent);
      font-weight: 700;
    }

    /* Projects */
    .proj {
      background: #f8fafc;
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: 16px 18px;
      margin-bottom: 12px;
    }

    .proj h3 {
      font-size: 14.5px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .proj p {
      font-size: 12.5px;
      color: #475569;
      margin-bottom: 8px;
    }

    .proj .tags {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }

    .proj .tags span {
      font-size: 10.5px;
      font-weight: 600;
      color: var(--accent-2);
      background: #e0f2fe;
      padding: 2px 9px;
      border-radius: 5px;
    }

    /* Skills */
    .skills-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px 28px;
    }

    .skill-row {
      font-size: 13px;
    }

    .skill-row strong {
      color: var(--ink);
      font-weight: 700;
      display: block;
      margin-bottom: 2px;
      font-size: 12.5px;
    }

    .skill-row span {
      color: #475569;
      font-size: 12.5px;
    }

    /* Education */
    .edu h3 {
      font-size: 14.5px;
      font-weight: 700;
    }

    .edu .meta {
      font-size: 12.5px;
      color: var(--muted);
      display: flex;
      align-items: center;
      gap: 6px;
      margin-top: 2px;
    }

    /* Languages */
    .lang-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .lang-item {
      background: #f1f5f9;
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 6px 14px;
      font-size: 12.5px;
    }

    .lang-item strong {
      color: var(--ink);
    }

    .lang-item span {
      color: var(--muted);
      margin-left: 4px;
    }

    /* Buttons */
    .cv-actions {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      justify-content: center;
      margin-top: 32px;
      padding-top: 28px;
      border-top: 1px solid var(--line);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 26px;
      border-radius: 10px;
      font-weight: 600;
      font-size: 14px;
      text-decoration: none;
      transition: all 0.2s;
      border: none;
      cursor: pointer;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
      box-shadow: 0 6px 20px rgba(2, 132, 199, 0.3);
    }

    .btn-primary:hover {
      background: var(--accent-2);
      transform: translateY(-2px);
    }

    .btn-outline {
      background: #fff;
      border: 1px solid var(--line);
      color: var(--ink);
    }

    .btn-outline:hover {
      border-color: var(--accent);
      color: var(--accent);
    }

    @media (max-width: 640px) {
      .cv-header {
        padding: 28px 24px;
        text-align: center;
        justify-content: center;
      }

      .cv-contact {
        justify-content: center;
      }

      .cv-body {
        padding: 26px 22px;
      }

      .skills-grid {
        grid-template-columns: 1fr;
      }

      .job-head {
        flex-direction: column;
      }
    }

    @media print {
      body {
        background: #fff;
        padding: 0;
      }

      .sheet {
        box-shadow: none;
        border-radius: 0;
      }

      .cv-actions {
        display: none;
      }

      .cv-contact a {
        color: #fff;
        border-bottom: none;
      }
    }
  </style>
</head>

<body>

  <div class="sheet">

    <div class="cv-header">
      <img src="<?= htmlspecialchars($d['photo']) ?>" alt="<?= htmlspecialchars($d['name']) ?>" class="cv-photo" />
      <div class="cv-head-text">
        <h1><?= htmlspecialchars($d['name']) ?></h1>
        <div class="role"><?= htmlspecialchars($d['title']) ?></div>
        <div class="cv-contact">
          <?php if (!empty($d['email'])): ?>
            <a href="<?= htmlspecialchars($emailHref) ?>">
              <i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($d['email']) ?>
            </a>
          <?php endif; ?>

          <?php if (!empty($d['phone'])): ?>
            <a href="<?= htmlspecialchars($phoneHref) ?>">
              <i class="fa-solid fa-phone"></i> <?= htmlspecialchars($d['phone']) ?>
            </a>
          <?php endif; ?>

          <?php if (!empty($website)): ?>
            <a href="<?= htmlspecialchars($website) ?>" target="_blank" rel="noopener noreferrer">
              <i class="fa-solid fa-globe"></i> <?= htmlspecialchars(preg_replace('#^https?://#', '', $website)) ?>
            </a>
          <?php endif; ?>

          <?php if (!empty($linkedin)): ?>
            <a href="<?= htmlspecialchars($linkedin) ?>" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-linkedin"></i> LinkedIn
            </a>
          <?php endif; ?>

          <?php if (!empty($github)): ?>
            <a href="<?= htmlspecialchars($github) ?>" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-github"></i> GitHub
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="cv-body">

      <div class="cv-section">
        <h2><i class="fa-solid fa-user"></i> Professional Summary</h2>
        <p class="cv-summary"><?= htmlspecialchars($d['summary']) ?></p>
      </div>

      <div class="cv-section">
        <h2><i class="fa-solid fa-briefcase"></i> Experience</h2>
        <?php foreach ($d['experience'] as $exp): ?>
          <div class="job">
            <div class="job-head">
              <h3><?= htmlspecialchars($exp['role']) ?></h3>
              <span class="date"><?= htmlspecialchars($exp['start']) ?> – <?= htmlspecialchars($exp['end']) ?></span>
            </div>
            <div class="job-company">
              <i class="fa-solid fa-building"></i>
              <?= htmlspecialchars($exp['company']) ?> — <?= htmlspecialchars($exp['location']) ?>
            </div>
            <ul>
              <?php foreach ($exp['bullets'] as $b): ?>
                <li><?= htmlspecialchars($b) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="cv-section">
        <h2><i class="fa-solid fa-code"></i> Key Projects</h2>
        <?php foreach ($d['projects'] as $p): ?>
          <div class="proj">
            <h3>
              <?php if (!empty($p['slug'])): ?>
                <a href="project.php?slug=<?= urlencode($p['slug']) ?>" style="color: inherit; text-decoration: none;">
                  <?= htmlspecialchars($p['title']) ?>
                </a>
              <?php else: ?>
                <?= htmlspecialchars($p['title']) ?>
              <?php endif; ?>
            </h3>
            <p><?= htmlspecialchars($p['short']) ?></p>
            <div class="tags">
              <?php foreach ($p['tags'] as $t): ?>
                <span><?= htmlspecialchars($t['name']) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="cv-section">
        <h2><i class="fa-solid fa-layer-group"></i> Skills</h2>
        <div class="skills-grid">
          <?php foreach ($d['skills'] as $s): ?>
            <div class="skill-row">
              <strong><?= htmlspecialchars($s['title']) ?></strong>
              <span><?= htmlspecialchars($s['items']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="cv-section">
        <h2><i class="fa-solid fa-graduation-cap"></i> Education</h2>
        <?php foreach ($d['education'] as $e): ?>
          <div class="edu">
            <h3><?= htmlspecialchars($e['degree']) ?></h3>
            <div class="meta">
              <i class="fa-solid fa-location-dot"></i>
              <?= htmlspecialchars($e['school']) ?> — <?= htmlspecialchars($e['location']) ?>
               | 
              <?= htmlspecialchars($e['start']) ?> – <?= htmlspecialchars($e['end']) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="cv-section">
        <h2><i class="fa-solid fa-language"></i> Languages</h2>
        <div class="lang-grid">
          <?php foreach ($d['languages'] as $lang => $level): ?>
            <div class="lang-item">
              <strong><?= htmlspecialchars($lang) ?></strong>
              <span>— <?= htmlspecialchars($level) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="cv-actions">
        <a href="download-cv.php" class="btn btn-primary">
          <i class="fa-solid fa-download"></i> Download PDF
        </a>
        <a href="index.php" class="btn btn-outline">
          <i class="fa-solid fa-arrow-left"></i> Back to Portfolio
        </a>
      </div>

    </div>
  </div>

</body>

</html>