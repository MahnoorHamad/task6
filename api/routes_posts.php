<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function route_viewer_posts() {
    require_role(['viewer','editor','admin']);
    global $pdo;
    $rows = $pdo->query("SELECT id, title, body, author_id, created_at, updated_at FROM posts ORDER BY created_at DESC")->fetchAll();
    send_json(['data'=>$rows]);
}

function route_editor_posts_create() {
    $user = require_role(['editor','admin']);
    $b = get_body_json();
    $title = trim($b['title'] ?? '');
    $body = trim($b['body'] ?? '');

    if ($title === '' || $body === '') {
        send_json(['error'=>'Validation failed','details'=>['title and body required']], 422);
    }
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO posts (title, body, author_id, created_at, updated_at) VALUES (:t, :b, :aid, NOW(), NOW())");
    $stmt->execute([':t'=>$title, ':b'=>$body, ':aid'=>$user['id']]);
    send_json(['message'=>'Post created']);
}

function route_editor_posts_update($id) {
    require_role(['editor','admin']);
    $b = get_body_json();
    $title = trim($b['title'] ?? '');
    $body = trim($b['body'] ?? '');
    if ($title === '' || $body === '') {
        send_json(['error'=>'Validation failed','details'=>['title and body required']], 422);
    }
    global $pdo;
    $stmt = $pdo->prepare("UPDATE posts SET title=:t, body=:b, updated_at=NOW() WHERE id=:id");
    $stmt->execute([':t'=>$title, ':b'=>$body, ':id'=>$id]);
    if ($stmt->rowCount() === 0) send_json(['error'=>'Post not found'], 404);
    send_json(['message'=>'Post updated']);
}

function route_admin_posts_delete($id) {
    require_role('admin');
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id=:id");
    $stmt->execute([':id'=>$id]);
    if ($stmt->rowCount() === 0) send_json(['error'=>'Post not found'], 404);
    http_response_code(204);
    exit;
}
