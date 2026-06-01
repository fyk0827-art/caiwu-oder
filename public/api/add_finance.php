<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

$conn = getDBConnection();

$appId = $_POST['app_id'] ?? '';
$time = $_POST['time'] ?? '';
$adDebt = $_POST['ad_debt'] ?? 0;
$revenueDeduct = $_POST['revenue_deduct'] ?? 0;

if ($appId && $time) {
    $timestamp = is_numeric($time) ? (int)$time : strtotime($time);
    $stmt = $conn->prepare("INSERT INTO finance (app_id, time, ad_debt, revenue_deduct) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('iidd', $appId, $timestamp, $adDebt, $revenueDeduct);
    $stmt->execute();
    echo json_encode(['id' => $stmt->insert_id]);
} else {
    echo json_encode(['error' => 'app_id and time required']);
}
$conn->close();
?>