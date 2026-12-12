<?php
/* FOR ACCORD Spotting – enregistrement en ligne partagé (fichiers JSON, sans base de données).
   GET  spot.php?code=XXXX[&head=1]          -> {ok, rev, saved[, data]}
   POST spot.php {code?, baseRev?, data}     -> {ok, code, rev, saved}
        409 {ok:false, error:'conflict', rev, saved, data} si quelqu'un a enregistré depuis baseRev.
   Toute personne qui a le lien peut enregistrer. Les projets sont dans api/spots/ (protégé). */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$dir = __DIR__ . '/spots';
if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
if (!file_exists($dir . '/.htaccess')) {
  @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
}
function out($a, $code = 200) { http_response_code($code); echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }
function okCode($c) { return is_string($c) && preg_match('/^[a-z0-9]{10}$/', $c); }
function meta($dir, $c) { $m = json_decode(@file_get_contents("$dir/$c.meta.json"), true); return is_array($m) ? $m : []; }
function newCode($dir) {
  $abc = 'abcdefghijkmnpqrstuvwxyz23456789';
  for ($n = 0; $n < 20; $n++) {
    $c = ''; $b = random_bytes(10);
    for ($i = 0; $i < 10; $i++) { $c .= $abc[ord($b[$i]) % strlen($abc)]; }
    if (!file_exists("$dir/$c.json")) return $c;
  }
  out(['ok' => false, 'error' => 'Code indisponible'], 500);
}
$MAX = 4 * 1024 * 1024;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $c = $_GET['code'] ?? '';
  if (!okCode($c) || !file_exists("$dir/$c.json")) out(['ok' => false, 'error' => 'Projet introuvable'], 404);
  $m = meta($dir, $c);
  $res = ['ok' => true, 'rev' => (int)($m['rev'] ?? 1), 'saved' => $m['saved'] ?? null];
  if (empty($_GET['head'])) $res['data'] = json_decode(file_get_contents("$dir/$c.json"), true);
  out($res);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(['ok' => false, 'error' => 'Méthode non prise en charge'], 405);
$raw = file_get_contents('php://input');
if (strlen($raw) > $MAX) out(['ok' => false, 'error' => 'Projet trop volumineux'], 413);
$in = json_decode($raw, true);
if (!is_array($in) || !is_array($in['data'] ?? null) || ($in['data']['format'] ?? '') !== 'for-accord-spotting')
  out(['ok' => false, 'error' => 'Données non reconnues'], 400);
$data = json_encode($in['data'], JSON_UNESCAPED_UNICODE);
$now = gmdate('c');
$code = $in['code'] ?? '';

/* verrou pour que deux enregistrements simultanés ne se croisent pas */
$lock = fopen("$dir/.lock", 'c');
if ($lock) flock($lock, LOCK_EX);

if ($code !== '') {
  if (!okCode($code) || !file_exists("$dir/$code.json")) out(['ok' => false, 'error' => 'Projet introuvable'], 404);
  $m = meta($dir, $code);
  $rev = (int)($m['rev'] ?? 1);
  if ((int)($in['baseRev'] ?? 0) !== $rev) {
    out(['ok' => false, 'error' => 'conflict', 'rev' => $rev, 'saved' => $m['saved'] ?? null,
         'data' => json_decode(file_get_contents("$dir/$code.json"), true)], 409);
  }
  @copy("$dir/$code.json", "$dir/$code.prev.json");
  $m['rev'] = $rev + 1;
} else {
  $code = newCode($dir);
  $m = ['rev' => 1, 'created' => $now];
}
$m['saved'] = $now;
if (file_put_contents("$dir/$code.json.tmp", $data) === false) out(['ok' => false, 'error' => 'Écriture impossible sur le serveur'], 500);
rename("$dir/$code.json.tmp", "$dir/$code.json");
file_put_contents("$dir/$code.meta.json", json_encode($m));
out(['ok' => true, 'code' => $code, 'rev' => $m['rev'], 'saved' => $now]);
