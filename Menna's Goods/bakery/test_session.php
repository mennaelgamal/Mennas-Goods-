<?php
session_start();
echo "<pre>";
if (isset($_SESSION['user_id'])) {
    echo "Logged in as user_id: " . $_SESSION['user_id'] . "\n";
} else {
    echo "Not logged in.\n";
}
echo "</pre>";
