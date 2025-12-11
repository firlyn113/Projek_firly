<?php
session_start();
session_unset();
session_destroy();
session_write_close();
setcookie(session_name(), '', 0, '/');
session_regenerate_id(true);

echo "Session cleared. <a href='index.php'>Kembali ke Home</a>";
?>