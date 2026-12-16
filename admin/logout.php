<?php
require_once __DIR__ . '/../inc/auth.php';

if (isset($_SESSION['user'])) {
    audit_log($_SESSION['user']['username'], $_SESSION['user']['user_id'], 'admin_logout', 'users', $_SESSION['user']['user_id']);
}

unset($_SESSION['user']);
unset($_SESSION['citizen']);
session_destroy();

header('Location: ' . admin_url('login.php?loggedout=1'));
exit;
