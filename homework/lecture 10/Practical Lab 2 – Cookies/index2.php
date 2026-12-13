<?php
// ساخت کوکی (زبان فارسی) با انقضای 1 ساعت
setcookie("user_language", "fa", time() + 3600, "/");

// خواندن کوکی
if(isset($_COOKIE['user_language'])) {
    echo "Language: " . $_COOKIE['user_language'];
}

// تغییر مقدار
setcookie("user_language", "en", time() + 3600, "/");

// حذف کوکی (با گذاشتن زمان انقضا در گذشته)
setcookie("user_language", "", time() - 3600, "/");
?>