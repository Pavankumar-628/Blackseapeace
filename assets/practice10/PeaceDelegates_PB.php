<?php
$delegates = [
    ["id" => "DEL-01", "name" => "Elena Popescu", "region" => "Romania (Black Sea)", "organization" => "Bucharest Civic Forum", "role" => "Mediator", "confirmed" => true],
    ["id" => "DEL-02", "name" => "Dr. Marcus Vance", "region" => "United States (NH)", "organization" => "Rivier University Peace Guild", "role" => "Keynote Speaker", "confirmed" => true],
    ["id" => "DEL-03", "name" => "Taras Kovalenko", "region" => "Ukraine (Black Sea)", "organization" => "Odesa Maritime Youth Coalition", "role" => "Youth Delegate", "confirmed" => true],
    ["id" => "DEL-04", "name" => "Sarah Jenkins", "region" => "United States (NH)", "organization" => "Greater Nashua Interfaith Council", "role" => "Observer", "confirmed" => false]
];
$confirmedCount = count(array_filter($delegates, fn($d) => $d['confirmed']));
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Nashua Peace Initiative - Delegate Registry</title>
<style>body{font-family:Arial,sans-serif;margin:30px;background:#f8fafc;color:#0f172a}h2{color:#0d9488}table{width:100%;border-collapse:collapse;background:#fff;margin-top:15px}th,td{border:1px solid #cbd5e1;padding:10px;text-align:left}th{background:#0d9488;color:#fff}.badge-yes{color:#15803d;font-weight:bold}.badge-no{color:#b91c1c;font-weight:bold}</style>
</head>
<body>
<h2>Nashua Peace Initiative — Conference Delegate Registry</h2>
<p><strong>Total Registered:</strong> <?= count($delegates) ?> | <strong>Confirmed Delegates:</strong> <?= $confirmedCount ?></p>
<table>
<tr><th>ID</th><th>Delegate Name</th><th>Region</th><th>Organization</th><th>Committee Role</th><th>Status</th></tr>
<?php foreach ($delegates as $delegate): ?>
<tr>
<td><?= htmlspecialchars($delegate['id']) ?></td>
<td><?= htmlspecialchars($delegate['name']) ?></td>
<td><?= htmlspecialchars($delegate['region']) ?></td>
<td><?= htmlspecialchars($delegate['organization']) ?></td>
<td><?= htmlspecialchars($delegate['role']) ?></td>
<td class="<?= $delegate['confirmed'] ? 'badge-yes' : 'badge-no' ?>"><?= $delegate['confirmed'] ? 'Confirmed' : 'Pending' ?></td>
</tr>
<?php endforeach; ?>
</table>
<p style="margin-top:18px;"><a href="../../class-work.html">← Back to Grants &amp; Delegates</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html">← Back to Class</a></p>
</body></html>