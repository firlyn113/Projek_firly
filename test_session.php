<?php
require_once 'includes/init.php';

echo "<h2>Session Test</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";
echo "is_logged_in: " . ($_GLOBAL['is_logged_in'] ? 'YES' : 'NO') . "<br>";
echo "user_id: " . $_GLOBAL['user_id'] . "<br>";
echo "username: " . $_GLOBAL['username'] . "<br>";
echo "user_kategori: " . $_GLOBAL['user_kategori'] . "<br>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>Global Data:</h3>";
echo "<pre>";
print_r($_GLOBAL);
echo "</pre>";
?>