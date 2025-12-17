<?php
require_once __DIR__ . '/../includes/functions.php';
session_destroy();
session_start();
$_SESSION['flash'] = '您已退出登录。';
redirect('/public/index.php');


