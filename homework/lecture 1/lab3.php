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
        .arithmetic{
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 360px;
            text-align: center;
            line-height: 40px;

        }

    </style>
</head>
<body>
    <?php
    $num1 = 20;
    $num2 = 10;
    $sum = $num1 + $num2;
    $differnce = $num1 - $num2;
    $multiplication = $num1 * $num2;
    $division = $num1 / $num2;
    ?>
    <div class="arithmetic">
    <h2>Computation of numbers:</h2>

        <?php
         $remainder = $num1 % $num2;
    echo "Sum = " . $sum . "<br>";
    echo "differnce = " . $differnce. "<br>";
    echo " multiplication = " . $multiplication . "<br>";
    echo "division = " . $division . "<br>";
    echo "remainder = " . $remainder . "<br>";
    ?> 
    </div>
    
    
</body>
</html>