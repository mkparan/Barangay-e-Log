<?php
require_once __DIR__ . '/../inc/auth.php';

if (isset($_SESSION['citizen'])) {
    audit_log($_SESSION['citizen']['cin'], null, 'citizen_logout', 'citizens', $_SESSION['citizen']['citizen_id']);
}

unset($_SESSION['citizen']);
unset($_SESSION['user']);
session_destroy();

header('Location: ' . public_url('login.php?loggedout=1'));
exit;
