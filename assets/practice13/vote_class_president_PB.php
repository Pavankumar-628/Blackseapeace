<?php
session_start();
$isCampus = (strpos($_SERVER['HTTP_HOST'] ?? '', 'rivier.edu') !== false);
$db_host  = "localhost";
$db_user  = $isCampus ? "pborra" : "root";
$db_pass  = $isCampus ? "0063399" : "Pavan@137";
$db_name  = $isCampus ? "pborra" : "nashua_peace_db";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
$useDb = ($conn && !$conn->connect_error);
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["candidate_id"])) {
    $cid = intval($_POST["candidate_id"]);
    $voter = htmlspecialchars(trim($_POST["voter_label"] ?? "Nashua Peace Initiative Student"));
    if ($useDb) {
        $stmt = $conn->prepare("CALL sp_CastClassPresidentVote(?, ?)");
        $stmt->bind_param("is", $cid, $voter);
        $stmt->execute();
        $stmt->close();
        while ($conn->next_result()) {;}
        $msg = "✓ Ballot recorded in MySQL via CALL sp_CastClassPresidentVote($cid, '$voter').";
    }
}
$rows = [];
if ($useDb) {
    $res = $conn->query("CALL sp_GetElectionLeaderboard()");
    if ($res) { while ($r = $res->fetch_assoc()) $rows[] = $r; while ($conn->next_result()) {;} }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Vote Class President — Pavan Kumar Borra</title></head>
<body style="font-family:Arial,sans-serif; background:#f8fafc; padding:30px;">
  <div style="max-width:820px; margin:auto; background:#fff; padding:26px; border-radius:12px; border:1px solid #cbd5e1;">
    <h2>🗳️ Vote President of This Class (PHP + MySQL Stored Procedures)</h2>
    <?php if ($msg): ?><p style="padding:10px; background:#dcfce7; color:#166534; font-weight:bold;"><?= $msg ?></p><?php endif; ?>
    <form method="POST" style="margin-bottom:16px;">
      <label>Voter Label: <input type="text" name="voter_label" value="Nashua Peace Initiative Student"></label>
      <select name="candidate_id">
        <?php foreach ($rows as $r): ?><option value="<?= $r['candidate_id'] ?>"><?= htmlspecialchars($r['candidate_name']) ?></option><?php endforeach; ?>
      </select>
      <button type="submit" style="background:#0d9488; color:#fff; padding:8px 14px; border:none; border-radius:6px; font-weight:bold;">Cast Vote</button>
    </form>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
      <tr><th>Candidate</th><th>Track</th><th>Hub</th><th>Votes</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr><td><?= htmlspecialchars($r['candidate_name']) ?></td><td><?= htmlspecialchars($r['degree_track']) ?></td><td><?= htmlspecialchars($r['city_name']) ?></td><td><strong><?= $r['vote_count'] ?></strong></td></tr>
      <?php endforeach; ?>
    </table>
    <p style="margin-top:18px;"><a href="../../practice13.html">← Back to Project</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html">← Back to Class</a></p>
  </div>
</body>
</html>
