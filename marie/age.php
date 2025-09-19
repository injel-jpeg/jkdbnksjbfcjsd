<?php
    $Age = 21;
    $Gender = "Female";

    if ($Gender == "Female" ) {
        if ($Age == 18) {
            echo "You are a Female Debutant";
        } 
        else {
            echo "You are not a Debutant";
        }    
    } elseif ($Gender == "Male"){
        if ($Age == 21) {
            echo "You are a Male Debutant";
        } 
        else {
            echo "You are not a Debutant";
        }    
    } else {
        echo "Input valid output";
    }   
?>