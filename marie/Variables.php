<?php

    $Item = "Ballpen";
    $Quantity = 10;
    $Price = 20;
    $Discount_Rate = 0.10;
    $Amount_Paid = 300;


    $Total = $Quantity * $Price;
    $Discount = $Total * $Discount_Rate;
    $Net_Total = $Total - $Discount;
    $Change = $Amount_Paid - $Net_Total;

    echo "Purchase Summary<br>";
    echo "-----------------------<br>";
    echo "Item: $Item<br>";
    echo "Quantity: $Quantity<br>";
    echo "Price per item: ₱$Price<br>";
    echo "Total before discount: ₱$Total<br>";
    echo "Discount (10%): ₱$Discount<br>";
    echo "Total after discount: ₱$Net_Total<br>";
    echo "Amount paid: ₱$Amount_Paid<br>";
    echo "Change: ₱$Change<br>";
?>