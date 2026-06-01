<?php
header('Content-Type: application/json');
require_once __DIR__ . '/includes/db.php';

$conn = getDBConnection();

$where = [];
$params = [];
$types = '';

if (!empty($_GET['app_id'])) {
    $where[] = 'f.app_id = ?';
    $params[] = $_GET['app_id'];
    $types .= 'i';
}

if (!empty($_GET['start_time'])) {
    $where[] = 'f.time >= ?';
    $params[] = (int)$_GET['start_time'];
    $types .= 'i';
}

if (!empty($_GET['end_time'])) {
    $where[] = 'f.time <= ?';
    $params[] = (int)$_GET['end_time'];
    $types .= 'i';
}

$sql = "SELECT f.id, a.app_name, f.time, f.ad_debt, f.revenue_deduct, (f.ad_debt + f.revenue_deduct) as balance 
        FROM finance f 
        JOIN app a ON f.app_id = a.id";

if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY f.time DESC';

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $row['time'] = date('Y-m-d', $row['time']);
    $row['ad_debt'] = floatval($row['ad_debt']);
    $row['revenue_deduct'] = floatval($row['revenue_deduct']);
    $row['balance'] = floatval($row['balance']);
    $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>
