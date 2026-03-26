<?php
// ============================================
// helpers/response.php - Response Helper
// ============================================
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function successResponse($message, $data = null) {
    return jsonResponse(['success' => true, 'message' => $message, 'data' => $data]);
}

function errorResponse($message, $code = 400) {
    return jsonResponse(['success' => false, 'error' => $message], $code);
}
?>