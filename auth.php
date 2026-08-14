<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function check_guest() {
    if (isset($_SESSION['user_id'])) {
        header("Location: dashboard.php");
        exit;
    }
}

function check_role($allowed_roles) {
    check_login();
    if (!is_array($allowed_roles)) {
        $allowed_roles = array($allowed_roles);
    }
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: dashboard.php");
        exit;
    }
}

function check_ownership($item_user_id) {
    check_login();
    if ($_SESSION['role'] === 'admin') {
        return true;
    }
    if ((int)$_SESSION['user_id'] !== (int)$item_user_id) {
        header("Location: dashboard.php");
        exit;
    }
    return true;
}
