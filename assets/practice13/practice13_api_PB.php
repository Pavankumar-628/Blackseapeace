<?php
header("Content-Type: application/json; charset=UTF-8");
mysqli_report(MYSQLI_REPORT_OFF);

$isCampus = (strpos($_SERVER['HTTP_HOST'] ?? '', 'rivier.edu') !== false);
$db_host  = "localhost";
$db_user  = $isCampus ? "pborra" : "root";
$db_pass  = $isCampus ? "0063399" : "Pavan@137";
$db_name  = $isCampus ? "pborra" : "nashua_peace_db";

$conn = @new mysqli($db_host, $db_user, $db_pass, $db_name);
if (!$conn || $conn->connect_error) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "MySQL connection failed: " . ($conn->connect_error ?? "Check credentials")]);
    exit;
}

$action = $_GET["action"] ?? $_POST["action"] ?? "load";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = json_decode(file_get_contents("php://input"), true) ?? $_POST;
    $action = $input["action"] ?? $action;

    if ($action === "add_candidate") {
        $name  = trim($input["name"] ?? "");
        $track = trim($input["track"] ?? "MSCS — Open Civic Tech");
        $slogan = trim($input["slogan"] ?? "Write-In Platform Candidate");
        $hubId = intval($input["hub_id"] ?? 1);
        if ($name !== "") {
            $stmt = $conn->prepare("INSERT INTO class_president_candidates (hub_id, candidate_name, degree_track, manifesto_slogan, vote_count) VALUES (?, ?, ?, ?, 1)");
            $stmt->bind_param("isss", $hubId, $name, $track, $slogan);
            $stmt->execute();
            $newId = $stmt->insert_id;
            $stmt->close();

            $voter = trim($input["voter"] ?? "Write-In Nomination");
            $audit = $conn->prepare("INSERT INTO president_ballot_audit (candidate_id, voter_label) VALUES (?, ?)");
            $audit->bind_param("is", $newId, $voter);
            $audit->execute();
            $audit->close();
        }
    } elseif ($action === "vote") {
        $cid   = intval($input["candidate_id"] ?? 0);
        $voter = trim($input["voter"] ?? "Nashua Peace Initiative Student");
        if ($cid > 0) {
            $stmt = $conn->prepare("CALL sp_CastClassPresidentVote(?, ?)");
            $stmt->bind_param("is", $cid, $voter);
            $stmt->execute();
            $stmt->close();
            while ($conn->next_result()) {;}
        }
    } elseif ($action === "rate_project") {
        $pid     = intval($input["project_id"] ?? 0);
        $rev     = trim($input["reviewer"] ?? "Pavan Kumar Borra");
        $stars   = intval($input["stars"] ?? 5);
        $comment = trim($input["comment"] ?? "");
        if ($pid > 0 && $stars >= 1 && $stars <= 5) {
            $stmt = $conn->prepare("CALL sp_SubmitProjectRating(?, ?, ?, ?)");
            $stmt->bind_param("isis", $pid, $rev, $stars, $comment);
            $stmt->execute();
            $stmt->close();
            while ($conn->next_result()) {;}
        }
    }
}

// Always return fresh state from MySQL
$candidates = [];
$resC = $conn->query("CALL sp_GetElectionLeaderboard()");
if ($resC) {
    while ($r = $resC->fetch_assoc()) {
        $candidates[] = [
            "id"     => intval($r["candidate_id"]),
            "name"   => $r["candidate_name"],
            "track"  => $r["degree_track"],
            "slogan" => $r["manifesto_slogan"],
            "votes"  => intval($r["vote_count"])
        ];
    }
    $resC->close();
    while ($conn->next_result()) {;}
}

$auditLogs = [];
$resA = $conn->query("SELECT a.voter_label, c.candidate_name, a.cast_timestamp FROM president_ballot_audit a INNER JOIN class_president_candidates c ON a.candidate_id = c.candidate_id ORDER BY a.ballot_id DESC LIMIT 10");
if ($resA) {
    while ($r = $resA->fetch_assoc()) {
        $auditLogs[] = [
            "voter"     => $r["voter_label"],
            "candidate" => $r["candidate_name"],
            "time"      => $r["cast_timestamp"]
        ];
    }
    $resA->close();
}

$projects = [];
$resP = $conn->query("CALL sp_GetProjectRatingsSummary()");
if ($resP) {
    while ($r = $resP->fetch_assoc()) {
        $projects[] = [
            "id"     => intval($r["project_id"]),
            "code"   => $r["project_code"],
            "title"  => $r["project_title"],
            "budget" => floatval($r["budget_usd"]),
            "stars"  => intval($r["total_stars"]),
            "count"  => intval($r["rating_count"])
        ];
    }
    $resP->close();
    while ($conn->next_result()) {;}
}

$reviews = [];
$resR = $conn->query("SELECT p.project_code, r.reviewer_name, r.star_score, r.review_comment FROM project_rating_reviews r INNER JOIN npi_diplomatic_projects p ON r.project_id = p.project_id ORDER BY r.review_id DESC LIMIT 8");
if ($resR) {
    while ($r = $resR->fetch_assoc()) {
        $reviews[] = [
            "project"  => $r["project_code"],
            "reviewer" => $r["reviewer_name"],
            "stars"    => intval($r["star_score"]),
            "comment"  => $r["review_comment"]
        ];
    }
    $resR->close();
}

echo json_encode([
    "ok"         => true,
    "schema"     => $db_name,
    "candidates" => $candidates,
    "auditLogs"  => $auditLogs,
    "projects"   => $projects,
    "reviews"    => $reviews
]);