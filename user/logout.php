<?php
// user/logout.php
session_destroy();
header('Location: ../index.php');
exit;
?>