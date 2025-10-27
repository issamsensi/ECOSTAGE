<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="radio.php" method="post">
        <input type="radio" name="rd" value="java">java<br>
        <input type="radio" name="rd" value="script">script<br>
        <input type="radio" name="rd" value="php">php<br>
        <input type="radio" name="rd" value="javascript">javascript<br>
        <input type="submit" name="s" value="confirm">
    </form>
</body>
</html>
<?php
    if(isset($_POST["s"])){
        if(empty($_POST["rd"])){
            echo "please select a language";
        }
        else{
            $pr = $_POST["rd"];
            echo $pr ;
        }

    }
    



?>