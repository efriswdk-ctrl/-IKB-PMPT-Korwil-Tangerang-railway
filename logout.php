<?php
session_start();
$_SESSION = [];
session_destroy();
require_once 'config/db.php';
header("Location: " . BASE_URL . "login.php");
exit();
