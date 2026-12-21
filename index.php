<?php
// Teto Word Of The Day – GET /api/v1/teto/ → {"Teto Word Of The Day!": "...", "date": "RRRR-MM-DD"}
// słowo zależy tylko od daty (Europe/Warsaw), więc cały dzień jest to samo · lista w slowa.txt obok
// ?date=RRRR-MM-DD – podgląd słowa na inny dzień
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: public, max-age=300');

date_default_timezone_set('Europe/Warsaw');
$dzien = date('Y-m-d');
if (isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'])) $dzien = $_GET['date'];

$slowa = [];
foreach (@file(__DIR__ . '/slowa.txt', FILE_IGNORE_NEW_LINES) ?: [] as $l) {
    $l = trim($l);
    if ($l !== '' && $l[0] !== '#') $slowa[] = $l;
}
if (!$slowa) $slowa = ['TETO IS WATCHING YOU'];

// stabilne „losowanie”: hash daty → indeks · kolejność dni nie idzie po kolei po liście
$i = hexdec(substr(hash('sha256', 'teto:' . $dzien), 0, 8)) % count($slowa);

echo json_encode(['Teto Word Of The Day!' => $slowa[$i], 'date' => $dzien], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
