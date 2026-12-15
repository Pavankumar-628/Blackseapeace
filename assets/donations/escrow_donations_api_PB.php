<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$isCampus = (strpos($_SERVER['HTTP_HOST'] ?? '', 'rivier.edu') !== false);
$db_host  = "localhost";
$db_user  = $isCampus ? "pborra" : "root";
$db_pass  = $isCampus ? "0063399" : "Pavan@137";
$db_name  = $isCampus ? "pborra" : "nashua_peace_db";

mysqli_report(MYSQLI_REPORT_OFF);

// Connect to MySQL server first so local nashua_peace_db is auto-created if needed
$conn = @new mysqli($db_host, $db_user, $db_pass);
if (!$conn || $conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Database connection error: ' . ($conn ? $conn->connect_error : 'Unable to connect to MySQL')
    ]);
    exit;
}

$conn->set_charset("utf8mb4");

if (!$isCampus) {
    $conn->query("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
}

if (!$conn->select_db($db_name)) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => "Could not select database '$db_name': " . $conn->error
    ]);
    exit;
}

// Ensure escrow_donations table exists
$createSql = "
    CREATE TABLE IF NOT EXISTS escrow_donations (
        donation_id INT AUTO_INCREMENT PRIMARY KEY,
        supporter_name VARCHAR(120) NOT NULL,
        amount_usd DECIMAL(10, 2) NOT NULL,
        designated_fund VARCHAR(140) NOT NULL,
        payment_method VARCHAR(50) NOT NULL DEFAULT 'PayPal Escrow',
        transaction_ref VARCHAR(60) NOT NULL DEFAULT 'TXN-VERIFIED',
        pledged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
";
if (!$conn->query($createSql)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Table creation error: ' . $conn->error]);
    exit;
}

// Auto-add payment_method & transaction_ref columns if upgrading an older table
$existingCols = [];
if ($colRes = $conn->query("SHOW COLUMNS FROM escrow_donations")) {
    while ($colRow = $colRes->fetch_assoc()) {
        $existingCols[] = $colRow['Field'];
    }
}
if (!in_array('payment_method', $existingCols, true)) {
    $conn->query("ALTER TABLE escrow_donations ADD COLUMN payment_method VARCHAR(50) NOT NULL DEFAULT 'PayPal Escrow' AFTER designated_fund");
}
if (!in_array('transaction_ref', $existingCols, true)) {
    $conn->query("ALTER TABLE escrow_donations ADD COLUMN transaction_ref VARCHAR(60) NOT NULL DEFAULT 'TXN-VERIFIED' AFTER payment_method");
}

// Seed initial records only if table is completely empty
$countRes = $conn->query("SELECT COUNT(*) AS cnt FROM escrow_donations");
$rowCount = $countRes ? (int)$countRes->fetch_assoc()['cnt'] : 0;
if ($rowCount === 0) {
    $conn->query("
        INSERT INTO escrow_donations (supporter_name, amount_usd, designated_fund, payment_method, transaction_ref) VALUES
        ('Greater Nashua Civic Alliance', 250.00, 'Black Sea Community Dialogue Fund', 'PayPal Escrow', 'PP-89412031'),
        ('Elena Popescu (Constanța Liaison)', 100.00, 'Civilian Maritime Safety & Education', 'Visa / Mastercard', 'CRD-77301944'),
        ('Rivier Peace & Diplomacy Fellows', 50.00, 'Greater Nashua Displaced Family Support', 'PayPal Escrow', 'PP-65109283'),
        ('Marcus Vance', 25.00, 'Black Sea Community Dialogue Fund', 'ACH / Bank Escrow', 'ACH-44291085')
    ");
}

// Handle POST: Save completed payment to MySQL
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        $data = $_POST;
    }

    $supporter = substr(trim((string)($data['supporter_name'] ?? '')), 0, 120);
    $amount    = (float)($data['amount_usd'] ?? 0);
    $fund      = substr(trim((string)($data['designated_fund'] ?? 'Black Sea Community Dialogue Fund')), 0, 140);
    $method    = substr(trim((string)($data['payment_method'] ?? 'PayPal Escrow')), 0, 50);
    $txnRef    = substr(trim((string)($data['transaction_ref'] ?? ('PP-' . mt_rand(10000000, 99999999)))), 0, 60);

    if ($supporter === '' || $amount <= 0) {
        http_response_code(400);
        echo json_encode([
            'status'  => 'error',
            'message' => 'Please enter a valid supporter name and contribution amount.'
        ]);
        $conn->close();
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO escrow_donations (supporter_name, amount_usd, designated_fund, payment_method, transaction_ref)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sdsss", $supporter, $amount, $fund, $method, $txnRef);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Insert failed: ' . $stmt->error]);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();
}

// Fetch all donations newest-first + aggregate total
$donations = [];
$totalRaised = 0.0;
$res = $conn->query("
    SELECT donation_id, supporter_name, amount_usd, designated_fund, payment_method, transaction_ref,
           DATE_FORMAT(pledged_at, '%b %d, %Y %h:%i %p') AS formatted_date
    FROM escrow_donations
    ORDER BY donation_id DESC
");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $totalRaised += (float)$r['amount_usd'];
        $donations[] = $r;
    }
}

$conn->close();

echo json_encode([
    'status'       => 'success',
    'database'     => $db_name,
    'total_raised' => number_format($totalRaised, 2, '.', ''),
    'donor_count'  => count($donations),
    'donations'    => $donations
]);