<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
$role = $_SESSION['user_role'] ?? '';
if (empty($_SESSION['user_id'])) { echo json_encode(['loggedIn'=>false,'role'=>'guest','label'=>'Login','url'=>'login.php']); exit; }
if ($role === 'admin') { echo json_encode(['loggedIn'=>true,'role'=>'admin','label'=>'Admin Panel','url'=>'admin.php']); exit; }
echo json_encode(['loggedIn'=>true,'role'=>'user','label'=>'My Account','url'=>'user_panel.php']);
