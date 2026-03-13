<?php
// api/save_message.php
include '../db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender = trim($_POST['sender'] ?? 'Anonymous');
    $content = trim($_POST['content'] ?? '');
    $color_scheme = $_POST['color_scheme'] ?? 'bg-paper-white';
    $font_style = $_POST['font_style'] ?? 'font-sans';

    // Basic Validation
    if (empty($content)) {
        echo json_encode(['success' => false, 'message' => '내용을 입력해주세요.']);
        exit;
    }

    if (mb_strlen($content) > 1000) {
        echo json_encode(['success' => false, 'message' => '메시지가 너무 깁니다. (최대 1000자)']);
        exit;
    }

    // Sanitize and validate inputs
    $sender = strip_tags($sender);
    $content = strip_tags($content);
    if (mb_strlen($sender) > 50) $sender = mb_substr($sender, 0, 50);

    // Strict color validation to prevent class injection
    $allowed_colors = ['bg-paper-white', 'bg-paper-yellow', 'bg-paper-blue', 'bg-paper-pink', 'bg-paper-green', 'bg-white', 'bg-rose-100', 'bg-sky-100', 'bg-amber-100', 'bg-emerald-100'];
    if (!in_array($color_scheme, $allowed_colors)) {
        $color_scheme = 'bg-paper-white';
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO messages (sender, content, color_scheme, font_style) VALUES (?, ?, ?, ?)");
        $stmt->execute([$sender, $content, $color_scheme, $font_style]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
