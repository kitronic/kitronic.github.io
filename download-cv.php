<?php
require __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

$d = require __DIR__ . '/data.php';

$accent = '#0284c7';
$ink = '#0f172a';
$muted = '#64748b';

$html = '
<style>
  @page { margin: 0; }
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: DejaVu Sans, sans-serif;
    color: ' . $ink . ';
    font-size: 10.5px;
    line-height: 1.55;
  }

  /* Wrapper مع margin من فوق + الجوانب */
  .page {
    padding: 40px 36px 36px 36px;
  }

  /* Header */
  .header {
    background: #0f172a;
    color: #ffffff;
    padding: 20px 24px;
    margin-bottom: 18px;
  }
  .header h1 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 3px;
    color: #ffffff;
  }
  .header .role {
    color: #7dd3fc;
    font-size: 11px;
    margin-bottom: 8px;
  }
  .header .contact {
    font-size: 9px;
    color: #cbd5e1;
    line-height: 1.7;
  }

  /* Sections */
  .section { margin-top: 16px; }
  .section-title {
    font-size: 10.5px;
    font-weight: bold;
    color: ' . $accent . ';
    text-transform: uppercase;
    letter-spacing: 1.2px;
    border-bottom: 1.5px solid #e2e8f0;
    padding-bottom: 4px;
    margin-bottom: 10px;
  }

  /* Summary */
  .summary { font-size: 10px; line-height: 1.7; color: #334155; }

  /* Experience */
  .job { margin-bottom: 12px; }
  .job-head { width: 100%; border-collapse: collapse; }
  .job-head td { vertical-align: top; }
  .job-title { font-size: 11px; font-weight: bold; }
  .job-date {
    font-size: 9px;
    color: ' . $accent . ';
    text-align: right;
    white-space: nowrap;
  }
  .job-company {
    font-size: 9.5px;
    color: ' . $muted . ';
    margin: 2px 0 5px 0;
  }
  .bullets { margin-left: 14px; }
  .bullets li {
    font-size: 9.5px;
    color: #334155;
    margin-bottom: 3px;
    line-height: 1.6;
  }

  /* Projects */
  .proj {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 8px 10px;
    margin-bottom: 7px;
  }
  .proj h3 { font-size: 10.5px; font-weight: bold; margin-bottom: 2px; }
  .proj p { font-size: 9px; color: #475569; margin-bottom: 5px; line-height: 1.5; }
  .tag {
    display: inline-block;
    background: #e0f2fe;
    color: #0369a1;
    font-size: 8px;
    font-weight: bold;
    padding: 2px 6px;
    margin: 2px 3px 0 0;
  }

  /* Skills */
  .skill { margin-bottom: 6px; }
  .skill strong { font-size: 9.5px; color: ' . $ink . '; }
  .skill span { font-size: 9.5px; color: #475569; }

  /* Education */
  .edu h3 { font-size: 11px; font-weight: bold; }
  .edu .meta { font-size: 9.5px; color: ' . $muted . '; margin-top: 2px; }

  /* Languages */
  .lang {
    display: inline-block;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    padding: 3px 9px;
    margin: 2px 5px 2px 0;
    font-size: 9.5px;
  }
</style>
';

$html .= '<div class="page">';

// ===== Header (بدون صورة) =====
$html .= '<div class="header">';
$html .= '<h1>' . htmlspecialchars($d['name']) . '</h1>';
$html .= '<div class="role">' . htmlspecialchars($d['title']) . '</div>';
$html .= '<div class="contact">' .
    htmlspecialchars($d['email']) . ' &nbsp;|&nbsp; ' .
    htmlspecialchars($d['phone']) . ' &nbsp;|&nbsp; ' .
    htmlspecialchars($d['website']) . '<br>' .
    'LinkedIn: ' . htmlspecialchars($d['linkedin']) . '<br>' .
    'GitHub: ' . htmlspecialchars($d['github']) .
    '</div>';
$html .= '</div>';

// ===== Summary =====
$html .= '<div class="section">';
$html .= '<div class="section-title">Professional Summary</div>';
$html .= '<div class="summary">' . htmlspecialchars($d['summary']) . '</div>';
$html .= '</div>';

// ===== Experience =====
$html .= '<div class="section">';
$html .= '<div class="section-title">Experience</div>';
foreach ($d['experience'] as $exp) {
    $html .= '<div class="job">';
    $html .= '<table class="job-head"><tr>';
    $html .= '<td class="job-title">' . htmlspecialchars($exp['role']) . '</td>';
    $html .= '<td class="job-date">' . htmlspecialchars($exp['start']) . ' – ' . htmlspecialchars($exp['end']) . '</td>';
    $html .= '</tr></table>';
    $html .= '<div class="job-company">' . htmlspecialchars($exp['company']) . ' — ' . htmlspecialchars($exp['location']) . '</div>';
    $html .= '<ul class="bullets">';
    foreach ($exp['bullets'] as $b) {
        $html .= '<li>' . htmlspecialchars($b) . '</li>';
    }
    $html .= '</ul>';
    $html .= '</div>';
}
$html .= '</div>';

// ===== Projects =====
$html .= '<div class="section">';
$html .= '<div class="section-title">Key Projects</div>';
foreach ($d['projects'] as $p) {
    $html .= '<div class="proj">';
    $html .= '<h3>' . htmlspecialchars($p['title']) . '</h3>';
    $html .= '<p>' . htmlspecialchars($p['short']) . '</p>';
    foreach ($p['tags'] as $t) {
        $html .= '<span class="tag">' . htmlspecialchars($t['name']) . '</span>';
    }
    $html .= '</div>';
}
$html .= '</div>';

// ===== Skills =====
$html .= '<div class="section">';
$html .= '<div class="section-title">Skills</div>';
foreach ($d['skills'] as $s) {
    $html .= '<div class="skill"><strong>' . htmlspecialchars($s['title']) . ':</strong> <span>' . htmlspecialchars($s['items']) . '</span></div>';
}
$html .= '</div>';

// ===== Education =====
$html .= '<div class="section">';
$html .= '<div class="section-title">Education</div>';
foreach ($d['education'] as $e) {
    $html .= '<div class="edu">';
    $html .= '<h3>' . htmlspecialchars($e['degree']) . '</h3>';
    $html .= '<div class="meta">' . htmlspecialchars($e['school']) . ' — ' . htmlspecialchars($e['location']) . ' &nbsp;|&nbsp; ' . htmlspecialchars($e['start']) . ' – ' . htmlspecialchars($e['end']) . '</div>';
    $html .= '</div>';
}
$html .= '</div>';

// ===== Languages =====
$html .= '<div class="section">';
$html .= '<div class="section-title">Languages</div>';
foreach ($d['languages'] as $lang => $level) {
    $html .= '<span class="lang"><strong>' . htmlspecialchars($lang) . '</strong> — ' . htmlspecialchars($level) . '</span>';
}
$html .= '</div>';

$html .= '</div>'; // .page

// ===== Dompdf =====
$options = new Options();
$options->set('isRemoteEnabled', true);
$options->set('isHtml5ParserEnabled', true);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Qussai-Al-Saffoury-CV.pdf', ['Attachment' => true]);