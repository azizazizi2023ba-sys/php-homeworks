<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $marks = 67;
    if($marks >= 90){
        echo "Excellent";
    }
    elseif($marks >= 70){
        echo "Good";
    }elseif($marks >= 55 ){
        echo "Passed";
    }else{
        echo "Failed";
    }

    ?>
    
</body>
</html>