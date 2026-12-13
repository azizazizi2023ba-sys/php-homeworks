<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    $errors = [];
    if (empty($name) || empty($email) || empty($phone)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    
    if (empty($errors)) {
        echo "Form validated successfully.";
    } else {
        foreach ($errors as $e) echo "<p>$e</p>";
    }
}
?>