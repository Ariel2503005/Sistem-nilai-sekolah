<?php
require "../auth/middleware.php";
require_once "../helpers/response.php";

$username = $currentUser['username'] ?? 'Unknown';
$role = $currentUser['role'] ?? 'Unknown';

jsonResponse([
    "message" => "Welcome $role: $username",
    "user_id" => $currentUser['uid']
]);
