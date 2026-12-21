<?php
// Teto Word Of The Day – GET /api/v1/teto/ → {"Teto Word Of The Day!": "...", "date": "YYYY-MM-DD"}
// the word depends only on the date (Europe/Warsaw), so it's the same all day · list in words.txt next to this file
// ?date=YYYY-MM-DD – peek at the word for another day
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=300');

date_default_timezone_set('Europe/Warsaw');
$day = date('Y-m-d');
if (isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'])) $day = $_GET['date'];

$words = [];
foreach (@file(__DIR__ . '/words.txt', FILE_IGNORE_NEW_LINES) ?: [] as $l) {
    $l = trim($l);
    if ($l !== '' && $l[0] !== '#') $words[] = $l;
}
if (!$words) $words = ['TETO IS WATCHING YOU'];

// stable "random": hash of the date → index · days don't walk the list in order
$i = hexdec(substr(hash('sha256', 'teto:' . $day), 0, 8)) % count($words);

echo json_encode(['Teto Word Of The Day!' => $words[$i], 'date' => $day], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
