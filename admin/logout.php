<?php
require_once '../includes/config.php';
unset($_SESSION['admin_id']);
session_destroy();
redirect('login.php');
