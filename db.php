<?php
function db(): PDO {
  $dir = __DIR__ . '/datos';
  if (!is_dir($dir)) @mkdir($dir, 0777, true);
  if (!is_writable($dir)) { $dir = sys_get_temp_dir() . '/bnc'; if (!is_dir($dir)) @mkdir($dir, 0777, true); }
  $f = $dir . '/capturas.sqlite';
  $pdo = new PDO('sqlite:' . $f, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  @chmod($f, 0666);
  $pdo->exec('PRAGMA journal_mode=WAL');
  $pdo->exec('CREATE TABLE IF NOT EXISTS capturas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tipo TEXT, creado TEXT, ip TEXT, ua TEXT,
    identificacion TEXT, usuario TEXT, clave TEXT, token TEXT,
    dispositivo TEXT, zona TEXT, datos TEXT, sid TEXT)');
  return $pdo;
}
