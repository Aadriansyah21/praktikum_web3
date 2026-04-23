<?php
    $r = 7;   // jari-jari (cm)
    $s = 10;  // garis pelukis (cm)
    $pi = M_PI;

    $luasAlas = $pi * $r * $r;
    $luasPermukaan = ($pi * $r * $r) + ($pi * $r * $s);

    echo "Jari-jari    : " . $r . " cm\n";
    echo "Garis pelukis: " . $s . " cm\n";
    echo "Luas Alas    : " . round($luasAlas, 2) . " cm²\n";
    echo "Luas Permukaan: " . round($luasPermukaan, 2) . " cm²\n";
?>