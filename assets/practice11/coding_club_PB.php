<?php
$clubMembers = [
    ["id" => "CC-101", "name" => "Elena Popescu", "track" => "Cyber-Diplomacy & OSINT", "level" => "Advanced", "hours" => 42, "active" => true],
    ["id" => "CC-102", "name" => "Taras Kovalenko", "track" => "Maritime GIS Mapping", "level" => "Intermediate", "hours" => 28, "active" => true],
    ["id" => "CC-103", "name" => "Nino Beridze", "track" => "Full-Stack Peace Portals", "level" => "Advanced", "hours" => 55, "active" => true],
    ["id" => "CC-104", "name" => "Sarah Jenkins", "track" => "Data Analytics & Grants", "level" => "Beginner", "hours" => 14, "active" => false],
    ["id" => "CC-105", "name" => "Dr. Marcus Vance", "track" => "Cyber-Diplomacy & OSINT", "level" => "Advanced", "hours" => 64, "active" => true]
];
$submissionAlert = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["member_name"])) {
    $newName = htmlspecialchars(trim($_POST["member_name"]));
    $newTrack = htmlspecialchars(trim($_POST["skill_track"] ?? "Full-Stack Peace Portals"));
    $newLevel = htmlspecialchars(trim($_POST["experience_level"] ?? "Beginner"));
    $newHours = max(1, intval($_POST["weekly_hours"] ?? 10));
    $clubMembers[] = ["id" => "CC-" . (101 + count($clubMembers)), "name" => $newName, "track" => $newTrack, "level" => $newLevel, "hours" => $newHours, "active" => true];
    $submissionAlert = "Registered member '$newName' into $newTrack ($newLevel).";
}
$totalHours = array_sum(array_column($clubMembers, "hours"));
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Coding Club — Lesson 2 PHP | Nashua Peace Initiative</title>
<style>body{font-family:'Segoe UI',Arial,sans-serif;margin:32px;background:#0f172a;color:#f8fafc}.container{max-width:960px;margin:auto;background:#1e293b;padding:28px;border-radius:12px;border:1px solid #334155}h1{color:#38bdf8;margin-top:0}.alert{background:#065f46;color:#d1fae5;padding:12px;border-radius:8px;margin-bottom:18px}form{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:24px;background:#0f172a;padding:16px;border-radius:8px}input,select,button{padding:10px;border-radius:6px;border:1px solid #475569;font-size:14px}input,select{background:#1e293b;color:#fff}button{background:#0284c7;color:#fff;font-weight:bold;cursor:pointer;border:none}table{width:100%;border-collapse:collapse;margin-top:12px}th,td{padding:12px;border-bottom:1px solid #334155;text-align:left}th{background:#0284c7;color:#fff}.badge-active{color:#4ade80;font-weight:bold}.badge-inactive{color:#f87171;font-weight:bold}</style>
</head>
<body><div class="container">
<h1>NPI Coding-Club Portal (Lesson 2 PHP Form &amp; Array Engine)</h1>
<p><strong>Total Roster:</strong> <?= count($clubMembers) ?> Members | <strong>Logged Coding Hours:</strong> <?= $totalHours ?> hrs</p>
<?php if ($submissionAlert): ?><div class="alert"><?= $submissionAlert ?></div><?php endif; ?>
<form method="POST">
<input type="text" name="member_name" placeholder="Developer Full Name" required>
<select name="skill_track"><option value="Full-Stack Peace Portals">Full-Stack Peace Portals</option><option value="Cyber-Diplomacy & OSINT">Cyber-Diplomacy &amp; OSINT</option><option value="Maritime GIS Mapping">Maritime GIS Mapping</option><option value="Data Analytics & Grants">Data Analytics &amp; Grants</option></select>
<select name="experience_level"><option value="Beginner">Beginner</option><option value="Intermediate">Intermediate</option><option value="Advanced">Advanced</option></select>
<input type="number" name="weekly_hours" min="1" max="100" value="10">
<button type="submit">+ Register Member</button>
</form>
<table><tr><th>ID</th><th>Member Name</th><th>Technical Track</th><th>Skill Tier</th><th>Logged Hours</th><th>Status</th></tr>
<?php foreach ($clubMembers as $m): ?>
<tr><td><?= $m['id'] ?></td><td><?= $m['name'] ?></td><td><?= $m['track'] ?></td><td><?= $m['level'] ?></td><td><?= $m['hours'] ?> hrs</td><td class="<?= $m['active']?'badge-active':'badge-inactive' ?>"><?= $m['active']?'Active':'Inactive' ?></td></tr>
<?php endforeach; ?>
</table>
<p style="margin-top:18px;"><a href="../../practice11.html" style="color:#38bdf8;">← Back to Fleet &amp; Cipher</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html" style="color:#facc15;">← Back to Class</a></p>
</div></body></html>