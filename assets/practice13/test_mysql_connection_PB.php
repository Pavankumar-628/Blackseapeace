<?php
$isCampus = (strpos($_SERVER['HTTP_HOST'] ?? '', 'rivier.edu') !== false);
$db_host  = "localhost";
$db_user  = $isCampus ? "pborra" : "root";
$db_pass  = $isCampus ? "0063399" : "Pavan@137";
$db_name  = $isCampus ? "pborra" : "nashua_peace_db";
$envLabel = $isCampus ? "Rivier AVD Server (csmysql)" : "Local XAMPP Environment";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
$connected = ($conn && !$conn->connect_error);

$activeSchema = $db_name;
if ($connected) {
  $dbRes = @$conn->query("SELECT DATABASE() AS active_db");
  if ($dbRes && $dbRow = $dbRes->fetch_assoc()) {
    $activeSchema = $dbRow['active_db'] ?: $db_name;
  }
}

$tables = ["regional_hubs", "class_president_candidates", "president_ballot_audit", "npi_diplomatic_projects", "project_rating_reviews"];
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Test MySQL Connection — Pavan Kumar Borra</title></head>
<body style="font-family:Arial,sans-serif; background:#0f172a; color:#f8fafc; padding:30px;">
  <div style="max-width:760px; margin:auto; background:#1e293b; padding:26px; border-radius:12px; border-top:4px solid #38bdf8;">
    <h2>🔌 MySQL Connection Diagnostic — Pavan Kumar Borra (Nashua Peace Initiative)</h2>
    <p><strong>Environment:</strong> <?= htmlspecialchars($envLabel) ?></p>
    <p><strong>Status:</strong> <?= $connected
      ? "<span style='color:#4ade80;'>✓ CONNECTION VERIFIED (Schema: " . htmlspecialchars($activeSchema) . ")</span>"
      : "<span style='color:#f87171;'>✗ CONNECTION FAILED (Target Schema: " . htmlspecialchars($db_name) . ") — " . htmlspecialchars($conn ? $conn->connect_error : 'Connection error') . "</span>" ?></p>
    <?php if ($connected): ?>
      <p><strong>Server Info:</strong> <?= htmlspecialchars($conn->server_info) ?></p>
      <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; margin-top:14px;">
        <tr style="background:#0f172a;"><th>Table Name</th><th>Live Row Count</th></tr>
        <?php foreach ($tables as $t):
          $r = @$conn->query("SELECT COUNT(*) AS c FROM `$t`");
          $cnt = ($r && $row = $r->fetch_assoc()) ? ($row['c'] . " rows") : "Table missing in " . htmlspecialchars($activeSchema);
        ?>
          <tr><td><?= htmlspecialchars($t) ?></td><td><?= htmlspecialchars($cnt) ?></td></tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
    <p style="margin-top:20px;">
      <a href="../../practice13.html" style="color:#38bdf8; font-weight:bold;">← Back to Project</a> |
      <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html" style="color:#facc15; font-weight:bold;">← Back to Class</a>
    </p>
  </div>
</body>
</html>