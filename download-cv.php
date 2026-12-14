<?php
require __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;

$cv = require __DIR__ . '/data.php';

// نبني HTML للـ CV (نفس محتوى cv.php)
$html = '<h1 style="margin-bottom:4px;">' . htmlspecialchars($cv['name']) . '</h1>';
$html .= '<p style="color:#0284c7;font-weight:600;margin-top:0;">' . htmlspecialchars($cv['title']) . '</p>';
$html .= '<p style="font-size:12px;color:#444;">' .
  htmlspecialchars($cv['email']) . ' | ' . htmlspecialchars($cv['phone']) . ' | ' .
  htmlspecialchars($cv['website']) . '</p>';

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Summary</h2>';
$html .= '<p style="font-size:12px;">' . htmlspecialchars($cv['summary']) . '</p>';

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Experience</h2>';
foreach ($cv['experience'] as $exp) {
  $html .= '<div style="margin-bottom:10px;">';
  $html .= '<strong>' . htmlspecialchars($exp['role']) . '</strong><br>';
  $html .= '<span style="font-size:11px;color:#666;">' . htmlspecialchars($exp['company']) . ' | ' . $exp['start'] . ' – ' . $exp['end'] . '</span><ul style="font-size:12px;padding-left:16px;">';
  foreach ($exp['bullets'] as $b) $html .= '<li>' . htmlspecialchars($b) . '</li>';
  $html .= '</ul></div>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Projects</h2>';
foreach ($cv['projects'] as $p) {
  $html .= '<div style="margin-bottom:10px;">';
  $html .= '<strong>' . htmlspecialchars($p['name']) . '</strong><br>';
  $html .= '<span style="font-size:12px;">' . htmlspecialchars($p['description']) . '</span><br>';
  $html .= '<span style="font-size:11px;color:#0369a1;">' . htmlspecialchars(implode(', ', $p['tech'])) . '</span>';
  $html .= '</div>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Skills</h2>';
foreach ($cv['skills'] as $group => $items) {
  $html .= '<p style="font-size:12px;margin:4px 0;"><strong>' . htmlspecialchars($group) . ':</strong> ' . htmlspecialchars(implode(', ', $items)) . '</p>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Education</h2>';
foreach ($cv['education'] as $e) {
  $html .= '<p style="font-size:12px;"><strong>' . htmlspecialchars($e['degree']) . '</strong><br>' . htmlspecialchars($e['school']) . ' | ' . $e['start'] . ' – ' . $e['end'] . '</p>';
}

$html .= '<h2 style="color:#0284c7;font-size:14px;border-bottom:1px solid #0284c7;">Languages</h2>';
foreach ($cv['languages'] as $lang => $level) {
  $html .= '<p style="font-size:12px;margin:2px 0;">' . htmlspecialchars($lang) . ' — ' . htmlspecialchars($level) . '</p>';
}

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Qussai-Al-Saffoury-CV.pdf', ['Attachment' => true]);