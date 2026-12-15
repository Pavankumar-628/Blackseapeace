<?php
$isCampus = (strpos($_SERVER['HTTP_HOST'] ?? '', 'rivier.edu') !== false);
$db_host  = "localhost";
$db_user  = $isCampus ? "pborra" : "root";
$db_pass  = $isCampus ? "0063399" : "Pavan@137";
$db_name  = $isCampus ? "pborra" : "nashua_peace_db";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
$useDb = ($conn && !$conn->connect_error);
$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["project_id"])) {
    $pid = intval($_POST["project_id"]);
    $rev = htmlspecialchars(trim($_POST["reviewer"] ?? "Nashua Peace Initiative Student"));
    $stars = intval($_POST["stars"] ?? 5);
    $comm = htmlspecialchars(trim($_POST["comment"] ?? ""));
    if ($useDb) {
        $stmt = $conn->prepare("CALL sp_SubmitProjectRating(?, ?, ?, ?)");
        $stmt->bind_param("isis", $pid, $rev, $stars, $comm);
        $stmt->execute();
        $stmt->close();
        while ($conn->next_result()) {;}
        $msg = "✓ 5-Star rating recorded via CALL sp_SubmitProjectRating($pid, '$rev', $stars).";
    }
}
$rows = [];
if ($useDb) {
    $res = $conn->query("CALL sp_GetProjectRatingsSummary()");
    if ($res) { while ($r = $res->fetch_assoc()) $rows[] = $r; while ($conn->next_result()) {;} }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Project Ratings — Pavan Kumar Borra</title></head>
<body style="font-family:Arial,sans-serif; background:#f8fafc; padding:30px;">
  <div style="max-width:860px; margin:auto; background:#fff; padding:26px; border-radius:12px; border:1px solid #cbd5e1;">
    <h2>⭐ Diplomatic Project Voting &amp; 5-Star Ratings (PHP + MySQL)</h2>
    <?php if ($msg): ?><p style="padding:10px; background:#dcfce7; color:#166534; font-weight:bold;"><?= $msg ?></p><?php endif; ?>
    <form method="POST" style="margin-bottom:16px;">
      <select name="project_id">
        <?php foreach ($rows as $r): ?><option value="<?= $r['project_id'] ?>"><?= htmlspecialchars($r['project_code'] . ' — ' . $r['project_title']) ?></option><?php endforeach; ?>
      </select>
      <input type="text" name="reviewer" placeholder="Reviewer Name" value="Pavan Kumar Borra">
      <select name="stars"><option value="5">5 Stars</option><option value="4">4 Stars</option><option value="3">3 Stars</option><option value="2">2 Stars</option><option value="1">1 Star</option></select>
      <input type="text" name="comment" placeholder="Review comment" required>
      <button type="submit" style="background:#0d9488; color:#fff; padding:8px 14px; border:none; border-radius:6px; font-weight:bold;">Rate Project</button>
    </form>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
      <tr><th>Code</th><th>Project Title</th><th>Hub</th><th>Ratings</th><th>Avg Rating</th></tr>
      <?php foreach ($rows as $r): ?>
        <tr><td><?= htmlspecialchars($r['project_code']) ?></td><td><?= htmlspecialchars($r['project_title']) ?></td><td><?= htmlspecialchars($r['city_name']) ?></td><td><?= $r['rating_count'] ?></td><td><strong>★ <?= $r['avg_rating'] ?> / 5.0</strong></td></tr>
      <?php endforeach; ?>
    </table>
    <p style="margin-top:18px;"><a href="../../practice13.html">← Back to Project</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html">← Back to Class</a></p>
  </div>
</body>
</html>
