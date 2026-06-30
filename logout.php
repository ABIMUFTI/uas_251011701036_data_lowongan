<?php
session_start();
session_destroy();
header('Location: http://localhost:8081/uas_251011701036_data _lowongan/view/auth/login.php');
exit();
?>