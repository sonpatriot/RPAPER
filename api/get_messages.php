<?php
// api/get_messages.php
include '../db.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 200");
    $messages = $stmt->fetchAll();
    echo json_encode(['success' => true, 'data' => $messages]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
