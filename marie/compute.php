<?php
    $no1 = $_POST['num1'];
    $no2 = $_POST['num2'];
    $no3 = $_POST['num3'];
    $no4 = $_POST['num4'];

    $sum = $no1 + $no2;
    $diff = $no3 - $no4;
    $pro = $no1 + $no3;
    $qou = $no2 + $no4;
    $ave = ($no1 + $no2 + $no3 + $no4) / 4;

    echo "The sum of $no1 and $no2 is: $sum<br>";
    echo "The difference of $no3 and $no4 is: $diff<br>";
    echo "The product of $no1 and $no3 is: $pro<br>";
    echo "The qoutient of $no2 and $no4 is: ".round($qou, 2);
    echo "<br>The sum of $no1, $no2, $no3, $no4 is: $ave";

?>