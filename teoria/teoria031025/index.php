<?php

    //funciones en php
    function suma($a, $b){
        return $a + $b;
    }

    function generarSaludo ($nombre){
        return "Hola, " . $nombre . "<br>";
    }

    echo generarSaludo ("Juan");


    function calcularTotal ($precio, $cantidad, $impuesto){

        $subtotal = $precio * $cantidad;
        $total = $subtotal + ($subtotal * $impuesto / 100);
        return $total;
    }

    echo calcularTotal(100, 2, 21);

    echo '<br>';
    //implode, pasa de array a String
    $palabras = ["Hola", "mundo", "desde", "PHP"];
    $palabras_implode = implode (",", $palabras);
    echo $palabras_implode;

    
    //explode
    $cadena = "Hola,mundo,desde,PHP";
    $palabras_implode = explode(",", $cadena);
    print_r($palabras_explode);


?>