<?php 
    $filename="../test.txt";
    echo "filename: ".$filename;

    $temp=strpos($filename, "..");
    echo "\nChecked filename: ".$temp;

    if ( 0 !== false) {
        echo "\nDenied";
    } else {
        echo "\nAllowed";
    }
?>

