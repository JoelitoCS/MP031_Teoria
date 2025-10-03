<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Hola pp2 teoria</h1>
    <?php

    echo '<h2>Hola subtitulo con comilla simples</h2>';
    echo "hola mundo con dos comillas";

    //El dolar es para definir variables en php

    $nom = "Miguel Angel";
    $apellido = "Saiz";
    $edad = 21;

    //Para imprimir variables, se puede hacer en la misma linea o en la siguiente y mencionando a frase, para concatenar una frase doble comilla siempre

    echo $frase = "<br>Hola soy $nom $apellido y tengo $edad años";


    //condicionales if, else, elseif

    //if 

    if($edad < 22){

        echo "<br>Eres mayor de edad";

    }else{

        echo "<br>Eres menor de edad";

    }

    //==
    //% 
    //!=
    //<=
    //>=
    //< >

    

    ?>

   
    <section class="div-padre">

    <?php
        //Bucles
    //for
    
    for($i= 0; $i <= 10; $i++){

         //tres formas de hacerlo, si necesito utilizar clases css, la mejor es la primera

        echo "<div class='num-box'>Numero : $i <br></div>";
        echo '<div class="num-box">Numero : ' . $i . ' <br></div>';
        echo "<div class=\"num-box\">Numero : $i <br></div>";

    }

    ?>

    </section>

    <style>
        .num-box{
            background-color: red;
            padding: 2rem;
        }
        .div-padre{
            background-color: green;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
    </style>


</body>
</html>