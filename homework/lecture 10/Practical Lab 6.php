<?php
session_start();
// اگر کاربر لاگین نکرده باشد، به صفحه لاگین فرستاده می‌شود
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

echo "Welcome to Dashboard! Your ID: " . $_SESSION['user_id'];
?>
<a href="logout.php">Logout</a>