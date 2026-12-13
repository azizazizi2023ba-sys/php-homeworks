<?php
session_start(); // شروع سشن

// ذخیره مقادیر
$_SESSION['name'] = "Ali";
$_SESSION['department'] = "Computer Science";

// خواندن مقادیر (در صفحه دیگر یا همین صفحه)
echo "Name: " . $_SESSION['name'] . "<br>";
echo "Dept: " . $_SESSION['department'] . "<br>";

// آپدیت یک مقدار
$_SESSION['department'] = "Software Engineering";

// حذف یک مقدار
unset($_SESSION['name']);
?>