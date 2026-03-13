<?php require_once __DIR__ . '/../app/helpers.php';
$_SESSION = [];
session_destroy();
header('Location: ' . url('index.php'));
exit;
