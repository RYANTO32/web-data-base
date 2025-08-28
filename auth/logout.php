<?php
// auth/logout.php
session_start();
session_unset();
session_destroy();
header("Location: /touringfund/auth/login.php");
exit;
