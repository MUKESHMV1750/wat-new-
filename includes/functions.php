<?php
// includes/functions.php
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function generateResponse($status, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}
