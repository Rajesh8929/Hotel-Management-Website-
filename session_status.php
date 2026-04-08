<?php

header('Content-Type: application/json; charset=utf-8');
session_start();

if (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    echo json_encode([
        'logged_in' => true,
        'user_name'  => $_SESSION['user_name'] ?? null,
        'user_email' => $_SESSION['user_email'] ?? null
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
