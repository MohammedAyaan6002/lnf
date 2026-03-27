<?php
echo "PHP is working!";
echo "<br>";
echo "Current directory: " . __DIR__;
echo "<br>";
echo "Base URL: " . (getenv('APP_BASE_URL') ?: 'http://localhost/New%20Folder');
?>
