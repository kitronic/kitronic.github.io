<?php
require __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;

$d = require __DIR__ . '/data.php';

$html = '<h1 style="margin-bottom:4px;">' . htmlspecialchars($d['name']) . '</h1>';
$html .= '<p style="color:#0284c7;font-weight:600;margin-top:0;">' . htmlspecialchars($d['title']) . '</p>';
$html .= '<p style="font-size:12px;color:#444;">' .
  htmlspecialchars($d['email']) . ' | ' . htmlspecialchars($d['phone']) . ' | ' .
  htmlspecialchars($d['website']) . '</p>';

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Summary</h2>';
$html .= '<p style="font-size:12px;">' . htmlspecialchars($d['summary']) . '</p>';

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Experience</h2>';
foreach ($d['experience'] as $exp) {
  $html .= '<div style="margin-bottom:10px;">';
  $html .= '<strong>' . htmlspecialchars($exp['role']) . '</strong><br>';
  $html .= '<span style="font-size:11px;color:#666;">' . htmlspecialchars($exp['company']) . ' | ' . htmlspecialchars($exp['start']) . ' – ' . htmlspecialchars($exp['end']) . '</span>';
  $html .= '<ul style="font-size:12px;padding-left:16px;">';
  foreach ($exp['bullets'] as $b) $html .= '<li>' . htmlspecialchars($b) . '</li>';
  $html .= '</ul></div>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Projects</h2>';
foreach ($d['projects'] as $p) {
  $html .= '<div style="margin-bottom:10px;">';
  $html .= '<strong>' . htmlspecialchars($p['title']) . '</strong><br>';
  $html .= '<span style="font-size:12px;">' . htmlspecialchars($p['description']) . '</span><br>';
  $tags = array_map(fn($t) => $t['name'], $p['tags']);
  $html .= '<span style="font-size:11px;color:#0369a1;">' . htmlspecialchars(implode(', ', $tags)) . '</span>';
  $html .= '</div>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Skills</h2>';
foreach ($d['skills'] as $s) {
  $html .= '<p style="font-size:12px;margin:4px 0;"><strong>' . htmlspecialchars($s['title']) . ':</strong> ' . htmlspecialchars($s['items']) . '</p>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Education</h2>';
foreach ($d['education'] as $e) {
  $html .= '<p style="font-size:12px;"><strong>' . htmlspecialchars($e['degree']) . '</strong><br>' . htmlspecialchars($e['school']) . ' | ' . htmlspecialchars($e['start']) . ' – ' . htmlspecialchars($e['end']) . '</p>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Languages</h2>';
foreach ($d['languages'] as $lang => $level) {
  $html .= '<p style="font-size:12px;margin:2px 0;">' . htmlspecialchars($lang) . ' — ' . htmlspecialchars($level) . '</p>';
}

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Qussai-Al-Saffoury-CV.pdf', ['Attachment' => true]);