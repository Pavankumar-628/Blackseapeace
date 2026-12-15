<?php
$hubs = [
  "nashua" => ["Nashua, New Hampshire, USA", 42.7654, -71.4676],
  "constanta" => ["Constanta, Romania (Black Sea)", 44.1598, 28.6348],
  "odesa" => ["Odesa, Ukraine (Black Sea)", 46.4825, 30.7233],
  "batumi" => ["Batumi, Georgia (Black Sea)", 41.6168, 41.6367]
];
$key = $_GET["hub"] ?? "nashua";
$sel = $hubs[$key] ?? $hubs["nashua"];
$url = "https://api.open-meteo.com/v1/forecast?latitude={$sel[1]}&longitude={$sel[2]}&current_weather=true&temperature_unit=fahrenheit&windspeed_unit=mph";
$raw = @file_get_contents($url);
$data = $raw ? json_decode($raw, true) : null;
$cw = $data["current_weather"] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Weather API — Pavan Kumar Borra</title></head>
<body style="font-family:Arial,sans-serif; background:#0f172a; color:#f8fafc; padding:30px;">
  <div style="max-width:760px; margin:auto; background:#1e293b; padding:26px; border-radius:12px; border-top:4px solid #facc15;">
    <h2>🌤️ Ask for Weather — Open-Meteo REST JSON API (PHP 8)</h2>
    <form method="GET" style="margin-bottom:16px;">
      <select name="hub">
        <?php foreach ($hubs as $k => $v): ?><option value="<?= $k ?>" <?= $k===$key?'selected':'' ?>><?= $v[0] ?></option><?php endforeach; ?>
      </select>
      <button type="submit" style="background:#facc15; color:#0f172a; padding:8px 14px; border:none; border-radius:6px; font-weight:bold;">Ask for Weather</button>
    </form>
    <?php if ($cw): ?>
      <p><strong>Location:</strong> <?= htmlspecialchars($sel[0]) ?></p>
      <p><strong>Temperature:</strong> <?= $cw["temperature"] ?> °F</p>
      <p><strong>Wind Speed:</strong> <?= $cw["windspeed"] ?> mph (Bearing: <?= $cw["winddirection"] ?>°)</p>
      <p><strong>Observed UTC:</strong> <?= htmlspecialchars($cw["time"]) ?></p>
    <?php else: ?>
      <p>Unable to fetch external REST API from server.</p>
    <?php endif; ?>
    <p style="margin-top:18px;"><a href="../../practice13.html" style="color:#38bdf8;">← Back to Project</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html" style="color:#facc15;">← Back to Class</a></p>
  </div>
</body>
</html>
