<?php
$msg = $_POST["msg"] ?? "BLACK SEA HUMANITARIAN CORRIDOR";
$shift = intval($_POST["shift"] ?? 5);
$encoded = "";
for ($i = 0; $i < strlen($msg); $i++) {
    $c = $msg[$i];
    if (ctype_alpha($c)) {
        $base = ctype_upper($c) ? 65 : 97;
        $encoded .= chr((ord($c) - $base + $shift) % 26 + $base);
    } else { $encoded .= $c; }
}
$sha256 = hash("sha256", $msg);
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><title>Diplomatic Cipher & SHA-256 — PHP</title></head>
<body style="font-family:Arial,sans-serif;margin:30px;background:#0f172a;color:#f8fafc;">
<h2>🔐 Diplomatic Dispatch Cipher &amp; SHA-256 Integrity Hash</h2>
<form method="POST" style="margin:15px 0;">
<input name="msg" value="<?= htmlspecialchars($msg) ?>" style="padding:8px;width:320px;">
<input type="number" name="shift" value="<?= $shift ?>" min="1" max="25" style="padding:8px;width:70px;">
<button type="submit" style="padding:8px 14px;background:#0d9488;color:#fff;border:none;border-radius:6px;">Sign &amp; Encrypt</button>
</form>
<p><strong>Caesar Cipher Output:</strong> <code><?= htmlspecialchars($encoded) ?></code></p>
<p><strong>SHA-256 Digest:</strong> <code><?= $sha256 ?></code></p>
<p style="margin-top:18px;"><a href="../../practice11.html" style="color:#38bdf8;">← Back to Fleet &amp; Cipher</a> | <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html" style="color:#facc15;">← Back to Class</a></p>
</body></html>