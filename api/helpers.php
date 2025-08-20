<?php

function send_json($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function get_body_json() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
        send_json(['error' => 'Invalid JSON body'], 400);
    }
    return $data ?: [];
}

function require_auth() {
    if (empty($_SESSION['user'])) {
        send_json(['error' => 'Unauthorized'], 401);
    }
    return $_SESSION['user'];
}

function require_role($roles) {
    $user = require_auth();
    $roles = is_array($roles) ? $roles : [$roles];
    if (!in_array($user['role'], $roles, true)) {
        send_json(['error' => 'Forbidden: insufficient role'], 403);
    }
    return $user;
}
