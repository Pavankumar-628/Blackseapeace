<?php
$workshops = [
    ["topic" => "De-escalation & Active Listening in Civic Disputes", "venue" => "Rivier University - Memorial Hall", "date" => "Nov 18, 2026", "capacity" => 50, "enrolled" => 42],
    ["topic" => "Black Sea Geopolitical History & Peace Frameworks", "venue" => "Online Zoom Auditorium", "date" => "Nov 22, 2026", "capacity" => 150, "enrolled" => 118],
    ["topic" => "Youth Leadership & Cross-Cultural Negotiation", "venue" => "Nashua Public Library - Theater", "date" => "Dec 03, 2026", "capacity" => 40, "enrolled" => 40],
    ["topic" => "Grant Writing for Grassroots Peace Organizations", "venue" => "Rivier University - Benoit Hall", "date" => "Dec 10, 2026", "capacity" => 30, "enrolled" => 15]
];
function getSeatStatus($capacity, $enrolled) {
    $remaining = $capacity - $enrolled;
    if ($remaining <= 0) return ["label" => "FULL (Waitlist Only)", "color" => "#b91c1c"];
    if ($remaining <= 10) return ["label" => "FILLING FAST ($remaining left)", "color" => "#d97706"];
    return ["label" => "OPEN ($remaining seats available)", "color" => "#15803d"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>NPI Workshop Seat Availability</title>
<style>body{font-family:Arial,sans-serif;margin:30px;background:#f8fafc;color:#0f172a}h2{color:#0d9488}table{width:100%;border-collapse:collapse;background:#fff;margin-top:15px}th,td{border:1px solid #cbd5e1;padding:10px;text-align:left}th{background:#0f766e;color:#fff}</style>
</head>
<body>
<h2>Nashua Peace Initiative — Mediation Workshop Enrollment Status</h2>
<table>
<tr><th>Workshop Topic</th><th>Venue</th><th>Date</th><th>Enrolled / Capacity</th><th>Availability Status</th></tr>
<?php foreach ($workshops as $w): $status = getSeatStatus($w['capacity'], $w['enrolled']); ?>
<tr>
<td><?= htmlspecialchars($w['topic']) ?></td><td><?= htmlspecialchars($w['venue']) ?></td><td><?= htmlspecialchars($w['date']) ?></td>
<td><?= $w['enrolled'] . " / " . $w['capacity'] ?></td><td style="color:<?= $status['color'] ?>;font-weight:bold;"><?= $status['label'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<p style="margin-top:18px;"><a href="../../class-work.html">← Back to Grants &amp; Delegates</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html">← Back to Class</a></p>
</body></html>