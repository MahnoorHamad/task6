<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function route_admin_users() {
    require_role('admin');
    global $pdo;
    $users = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
    send_json(['data'=>$users]);
}
