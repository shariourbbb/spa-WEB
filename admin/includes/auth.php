<?php
require_once __DIR__ . '/../../config/database.php';
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
