<?php
//  – front controller
require_once __DIR__ . '/routes_auth.php';
require_once __DIR__ . '/routes_users.php';
require_once __DIR__ . '/routes_posts.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$basePath = rtrim($scriptDir, '/');
$path = preg_replace('#^' . preg_quote($basePath, '#') . '#', '', $uri);
$path = '/' . ltrim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];

$segments = array_values(array_filter(explode('/', $path)));

if (count($segments) == 0) { echo json_encode(['message'=>'RBAC API – use /auth/*, /viewer/*, /editor/*, /admin/*']); exit; }

if ($segments[0] === 'auth') {
    if ($method === 'POST' && ($segments[1] ?? '') === 'register') route_auth_register();
    if ($method === 'POST' && ($segments[1] ?? '') === 'login') route_auth_login();
    if ($method === 'POST' && ($segments[1] ?? '') === 'logout') route_auth_logout();
    if ($method === 'GET'  && ($segments[1] ?? '') === 'me') route_auth_me();
}

if ($segments[0] === 'admin' && ($segments[1] ?? '') === 'users' && $method === 'GET') route_admin_users();

if ($segments[0] === 'viewer' && ($segments[1] ?? '') === 'posts' && $method === 'GET') route_viewer_posts();
if ($segments[0] === 'editor' && ($segments[1] ?? '') === 'posts' && $method === 'POST') route_editor_posts_create();
if ($segments[0] === 'editor' && ($segments[1] ?? '') === 'posts' && isset($segments[2]) && $method === 'PUT') route_editor_posts_update((int)$segments[2]);
if ($segments[0] === 'admin' && ($segments[1] ?? '') === 'posts' && isset($segments[2]) && $method === 'DELETE') route_admin_posts_delete((int)$segments[2]);

http_response_code(404);
echo json_encode(['error'=>'Route not found']);
