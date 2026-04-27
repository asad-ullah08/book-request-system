<?php
session_start();
session_unset();
session_destroy();
header("Location: /book-request-system/user/login.php");
exit();