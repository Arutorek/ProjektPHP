<?php
require 'common.php';

if (!is_post()) {
    http_response_code(405);
    exit;
}

check_csrf();

$_SESSION = [];
session_destroy();

redirect('index.php');
