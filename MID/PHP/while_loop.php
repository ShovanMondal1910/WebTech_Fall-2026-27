<?php

$count = 0;
while ($count <= 5){
    echo "Shovan <br>";
    $count++;
}

?>

<?php
// real life example
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#">
        <label for="year">year</label>
        <select name="" id="">
            <?php
            $year =2000;
            while ($year <= 2050){
            ?>
            
            <option value="<?php echo $year ?>"><?php echo $year ?></option>

            <?php
            $year++;
            }
            ?>
        </select>
        <br>
    </form>
</body>
</html>