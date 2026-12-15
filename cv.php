<?php
require __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;

$d = require __DIR__ . '/data.php';

$accent = '#0284c7';
$ink = '#0f172a';
$muted = '#64748b';

$html = '
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: DejaVu Sans, sans-serif; color: ' . $ink . '; font-size: 11px; line-height: 1.5; }
  .header { background: #0f172a; color: #fff; padding: 22px 26px; }
  .header h1 { font-size: 22px; font-weight: bold; margin-bottom: 2px; }
  .header .role { color: #7dd3fc; font-size: 12px; margin-bottom: 8px; }
  .header .contact { font-size: 9.5px; color: #cbd5e1; }
  .body { padding: 22px 26px; }
  h2 { font-size: 11px; letter-spacing: 1.2px; text-transform: uppercase; color: ' . $accent . '; border-bottom: 1.5px solid #e2e8f0; padding-bottom: 4px; margin: 18px 0 10px; }
  p { font-size: 10.5px; }
  .job { margin-bottom: 14px; }
  .job-head { font-weight: bold; font-size: 11.5px; }
  .job-company { color: ' . $muted . '; font-size: 10px; margin-bottom: 4px; }
  ul { margin-left: 14px; }
  li { font-size: 10px; color: #334155; margin-bottom: 3px; }
  .proj { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 10px; margin-bottom: 8px; }
  .proj h3 { font-size: 11px; margin-bottom: 2px; }
  .proj p { font-size: 9.5px; color: #475569; margin-bottom: 4px; }
  .tags span { display: inline-block; background: #e0f2fe; color: #0369a1; font-size: 8.5px; padding: 1px 6px; border-radius: 3px; margin: 2px 3px 2px 0; }
  .skill { margin-bottom: 6px; }
  .skill strong { font-size: 10px; }
  .skill span { font-size: 9.5px; color: #475569; }
  .edu { margin-bottom: 8px; }
  .lang { display: inline-block; background: #f1f5f9; border: 1px solid #e2e8f0; padding: 3px 8px; margin: 2px 4px 2px 0; font-size: 9.5px; border-radius: 4px; }
</style>
';

// Header
$html .= '<div class="header">';
$html .= '<h1>' . htmlspecialchars($d['name']) . '</h1>';
$html .= '<div class="role">' . htmlspecialchars($d['title']) . '</div>';
$html .= '<div class="contact">' .
  htmlspecialchars($d['email']) . ' &nbsp;|&nbsp; ' .
  htmlspecialchars($d['phone']) . ' &nbsp;|&nbsp; ' .
  htmlspecialchars($d['website']) . ' &nbsp;|&nbsp; LinkedIn &nbsp;|&nbsp; GitHub' .
  '</div>';
$html .= '</div>';

$html .= '<div class="body">';

// Summary
$html .= '<h2>Professional Summary</h2>';
$html .= '<p>' . htmlspecialchars($d['summary']) . '</p>';

// Experience
$html .= '<h2>Experience</h2>';
foreach ($d['experience'] as $exp) {
  $html .= '<div class="job">';
  $html .= '<div class="job-head">' . htmlspecialchars($exp['role']) . ' &nbsp;<span style="font-weight:normal;font-size:9.5px;color:' . $accent . ';">(' . htmlspecialchars($exp['start']) . ' – ' . htmlspecialchars($exp['end']) . ')</span></div>';
  $html .= '<div class="job-company">' . htmlspecialchars($exp['company']) . ' — ' . htmlspecialchars($exp['location']) . '</div>';
  $html .= '<ul>';
  foreach ($exp['bullets'] as $b) $html .= '<li>' . htmlspecialchars($b) . '</li>';
  $html .= '</ul></div>';
}

// Projects
$html .= '<h2>Key Projects</h2>';
foreach ($d['projects'] as $p) {
  $html .= '<div class="proj">';
  $html .= '<h3>' . htmlspecialchars($p['title']) . '</h3>';
  $html .= '<p>' . htmlspecialchars($p['short']) . '</p>';
  $html .= '<div class="tags">';
  foreach ($p['tags'] as $t) $html .= '<span>' . htmlspecialchars($t['name']) . '</span>';
  $html .= '</div></div>';
}

// Skills
$html .= '<h2>Skills</h2>';
foreach ($d['skills'] as $s) {
  $html .= '<div class="skill"><strong>' . htmlspecialchars($s['title']) . ':</strong> <span>' . htmlspecialchars($s['items']) . '</span></div>';
}

// Education
$html .= '<h2>Education</h2>';
foreach ($d['education'] as $e) {
  $html .= '<div class="edu"><strong>' . htmlspecialchars($e['degree']) . '</strong><br><span style="color:' . $muted . ';font-size:9.5px;">' . htmlspecialchars($e['school']) . ' — ' . htmlspecialchars($e['location']) . ' | ' . htmlspecialchars($e['start']) . ' – ' . htmlspecialchars($e['end']) . '</span></div>';
}

// Languages
$html .= '<h2>Languages</h2>';
foreach ($d['languages'] as $lang => $level) {
  $html .= '<span class="lang"><strong>' . htmlspecialchars($lang) . '</strong> — ' . htmlspecialchars($level) . '</span>';
}

$html .= '</div>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Qussai-Al-Saffoury-CV.pdf', ['Attachment' => true]);