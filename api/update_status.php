<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$input = json_decode(file_get_contents('php://input'), true);
$id = intval($input['id'] ?? 0);
$status = $input['status'] ?? '';

if ($id && in_array($status, ['pending','confirmed','completed','cancelled'])) {
    $db = getDB();
    $db->prepare("UPDATE bookings SET status = ? WHERE id = ?")->execute([$status, $id]);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
