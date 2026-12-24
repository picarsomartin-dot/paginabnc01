<?php
session_start();
require __DIR__ . '/db.php';
require __DIR__ . '/guard.php';
if (isset($_POST['k'])) { $_GET['k'] = $_POST['k']; if (clave_ok()) { $_SESSION['ok'] = 1; $_SESSION['k'] = $_POST['k']; } }
if (isset($_GET['salir'])) { session_destroy(); header('Location: admin.php'); exit; }
if (empty($_SESSION['ok'])) {
  echo '<!DOCTYPE html><meta charset="utf-8"><title>Acceso</title>';
  echo '<style>body{font-family:Segoe UI,Arial;background:#0f1522;color:#e8eefc;';
  echo 'display:flex;height:100vh;align-items:center;justify-content:center;margin:0}';
  echo 'form{background:#182135;padding:30px;border-radius:12px;width:320px}';
  echo 'h1{font-size:18px;margin:0 0 16px}input{width:100%;padding:11px;border-radius:6px;';
  echo 'border:1px solid #2c3b57;background:#0f1522;color:#fff;margin-bottom:12px}';
  echo 'button{width:100%;padding:12px;border:0;border-radius:6px;background:#2f6bff;';
  echo 'color:#fff;font-weight:700;cursor:pointer}</style>';
  echo '<form method="post"><h1>Acceso Administrador</h1>';
  echo '<input type="password" name="k" placeholder="Clave" autofocus required>';
  echo '<button>Entrar</button></form>';
  exit;
}
$k = htmlspecialchars($_SESSION['k']);
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><title>Panel BN</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{font-family:Segoe UI,Arial;background:#0f1522;color:#e8eefc;margin:0;padding:16px}
h1{font-size:17px;display:flex;align-items:center;gap:10px}
.barra{display:flex;gap:10px;align-items:center;margin-bottom:14px;font-size:13px}
a.btn{background:#2c3b57;color:#fff;padding:7px 12px;border-radius:6px;text-decoration:none}
#aviso{display:none;background:#7a1f1f;padding:10px;border-radius:6px;margin-bottom:12px;font-size:13px}
table{width:100%;border-collapse:collapse;font-size:12.5px;background:#141c2c}
th,td{padding:8px;text-align:left;border-bottom:1px solid #22304a;vertical-align:top}
th{background:#1b2438;font-size:11px;text-transform:uppercase;color:#8fa4c8}
tr.nuevo{background:#1d3a2a}
.tag{font-size:10px;padding:2px 6px;border-radius:4px;background:#2c3b57}
.tag.login{background:#2f6bff}.tag.token{background:#1c7a3c}.tag.lead{background:#7a5c1f}
code{color:#9fe3b0}
</style></head><body>
<h1>Capturas BN <span id="n" class="tag">0</span></h1>
<div class="barra"><a class="btn" href="?salir=1">Salir</a><span id="est">cargando</span></div>
<div id="aviso">Sin conexion con el servidor. Reintentando.</div>
<table><thead><tr><th>#</th><th>Tipo</th><th>Hora</th><th>Ident</th><th>Usuario</th><th>Clave</th><th>Token</th><th>IP</th><th>Zona</th></tr></thead>
<tbody id="t"></tbody></table>
<script>
var K = '<?= $k ?>';
var max = 0, prim = true;
function S() {
  var ac = new (window.AudioContext || window.webkitAudioContext)();
  var m = ac.createGain(); m.gain.value = 1.2; m.connect(ac.destination);
  var o = ac.createOscillator(); o.type = 'sawtooth';
  var t0 = ac.currentTime;
  o.frequency.setValueAtTime(420, t0);
  o.frequency.linearRampToValueAtTime(880, t0 + .35);
  o.frequency.linearRampToValueAtTime(420, t0 + .7);
  o.frequency.linearRampToValueAtTime(880, t0 + 1.05);
  o.connect(m); o.start(); o.stop(t0 + 1.6);
}
function cel(v) { var d = document.createElement('td'); d.textContent = v; return d; }
async function carga() {
  try {
    var r = await fetch('api?action=get_submissions&k=' + encodeURIComponent(K));
    if (!r.ok) throw 0;
    var j = await r.json();
    document.getElementById('aviso').style.display = 'none';
    document.getElementById('est').textContent = new Date().toLocaleTimeString();
    var t = document.getElementById('t');
    t.innerHTML = '';
    for (var i = 0; i < j.filas.length; i++) {
      var f = j.filas[i];
      var tr = document.createElement('tr');
      if (f.id > max && !prim) { tr.className = 'nuevo'; S(); }
      tr.appendChild(cel(f.id));
      var td = document.createElement('td');
      var sp = document.createElement('span');
      sp.className = 'tag ' + f.tipo; sp.textContent = f.tipo;
      td.appendChild(sp); tr.appendChild(td);
      tr.appendChild(cel((f.creado || '').slice(11, 19)));
      tr.appendChild(cel(f.identificacion || ''));
      tr.appendChild(cel(f.usuario || ''));
      tr.appendChild(cel(f.clave || ''));
      tr.appendChild(cel(f.token || ''));
      tr.appendChild(cel(f.ip || ''));
      tr.appendChild(cel(f.zona || ''));
      t.appendChild(tr);
      if (f.id > max) max = f.id;
    }
    document.getElementById('n').textContent = j.filas.length;
    prim = false;
  } catch (e) {
    document.getElementById('aviso').style.display = 'block';
  }
}
carga(); setInterval(carga, 5000);
</script></body></html>
