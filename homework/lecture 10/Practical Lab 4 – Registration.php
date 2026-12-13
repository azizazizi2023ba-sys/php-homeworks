<?php
// فرض بر اینکه $pdo متصل است
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // ولیدیشن اولیه
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->execute([$email, $hashed_password]);
            echo "Registration successful!";
        } catch (PDOException $e) {
            // مدیریت خطای ایمیل تکراری
            if ($e->getCode() == 23000) {
                echo "Email already exists.";
            } else {
                echo "Error occurred.";
            }
        }
    } else {
        echo "Invalid input.";
    }
}
?>