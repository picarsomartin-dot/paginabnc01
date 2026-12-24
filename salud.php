<?php
require __DIR__ . '/db.php';
try {
  $db = db();
  $db->prepare('INSERT INTO capturas (tipo,creado) VALUES (?,?)')->execute(['salud', date('c')]);
  http_response_code(200);
  echo 'ok';
} catch (Throwable $e) {
  http_response_code(503);
  echo 'fallo';
}
