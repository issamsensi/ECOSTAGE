<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test</title>
</head>
<body>
    <form action="test.php" method="POST">
        <label for="x">x</label>
        <input type="text" name="x"><br>
        <label for="c">operation</label>
        <input type="text" name="c"><br>
        <label for="y">y</label>
        <input type="text" name="y"><br>
        <input type="submit" value="calculer">
    </form>
</body>
</html>
<?php
    $c = $_POST["c"];
    $x = $_POST["x"];
    $y = $_POST["y"];
    $result = null;
    switch ($c) {
        case '+':
            $result = $x + $y;
            break;
        case '-':
            $result = $x - $y;
            break;
        case '*':
            $result = $x * $y;
            break;   
        case '/':
            if($y != 0){
                $result = $x / $y;
            }
            break; 
        default:
            $result = "invalide";
            break;
    }
    echo $result;
?>