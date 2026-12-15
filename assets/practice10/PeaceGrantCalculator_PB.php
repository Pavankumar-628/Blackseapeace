<?php
$initiatives = [
    "NPI-101" => ["title" => "Black Sea Youth Diplomacy Exchange", "region" => "Black Sea Basin", "gross_grant" => 45000.00],
    "NPI-102" => ["title" => "Nashua Community Mediation Workshops", "region" => "Southern NH", "gross_grant" => 12500.00],
    "NPI-103" => ["title" => "Cross-Border Maritime Dialogue", "region" => "Romania / Bulgaria", "gross_grant" => 68000.00],
    "NPI-104" => ["title" => "Academic Conflict Resolution Symposium", "region" => "Rivier Campus", "gross_grant" => 18000.00]
];
$adminRate = 0.08;
function calculateNetGrant($gross, $rate) {
    $overhead = $gross * $rate;
    return ["overhead" => $overhead, "net" => $gross - $overhead];
}
$totalGross = 0; $totalNet = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>NPI Grant Allocation Calculator</title>
<style>body{font-family:Arial,sans-serif;margin:30px;background:#f8fafc;color:#0f172a}h2{color:#0d9488}table{width:100%;border-collapse:collapse;background:#fff;margin-top:15px}th,td{border:1px solid #cbd5e1;padding:10px;text-align:left}th{background:#1e293b;color:#fff}.summary{margin-top:20px;padding:15px;background:#e2e8f0;border-left:4px solid #0d9488}</style>
</head>
<body>
<h2>Nashua Peace Initiative — Grant &amp; Budget Breakdown</h2>
<p>Administrative Overhead Rate Applied: <strong><?= ($adminRate * 100) ?>%</strong></p>
<table>
<tr><th>Code</th><th>Initiative Title</th><th>Target Region</th><th>Gross Grant ($)</th><th>Admin Overhead ($)</th><th>Net Program Funds ($)</th></tr>
<?php foreach ($initiatives as $code => $item): $calc = calculateNetGrant($item['gross_grant'], $adminRate); $totalGross += $item['gross_grant']; $totalNet += $calc['net']; ?>
<tr>
<td><?= $code ?></td><td><?= htmlspecialchars($item['title']) ?></td><td><?= htmlspecialchars($item['region']) ?></td>
<td>$<?= number_format($item['gross_grant'], 2) ?></td><td>$<?= number_format($calc['overhead'], 2) ?></td><td><strong>$<?= number_format($calc['net'], 2) ?></strong></td>
</tr>
<?php endforeach; ?>
</table>
<div class="summary"><p><strong>Total Gross Funding:</strong> $<?= number_format($totalGross, 2) ?></p><p><strong>Total Net Funds Deployed to Peace Programs:</strong> $<?= number_format($totalNet, 2) ?></p></div>
<p style="margin-top:18px;"><a href="../../class-work.html">← Back to Grants &amp; Delegates</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html">← Back to Class</a></p>
</body></html>