<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;

        }
        .profile{
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 360px;
            text-align: center;

        }

    </style>
</head>
<body>
    <?php
$name = "tawfiq";
$age = 21;
$semester = 5;
$department = "Software Engineerig";
?>
<div class="profile">
    <h2>Student Profile</h2>
    <?php
    echo "<p> Student name: " . $name . "</p>";
    echo "<p> Age: " . $age . "</p>";
    echo "<p> Semester: " . $semester . "</p>";
    echo "<p> Department: " . $department . "</p>";
    ?>


    


</div>

    
</body>
</html>