<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="login.php" method="post">
        <input type="text" name="nom" placeholder="nombre">
        <input type="text" name="contrasenya" placeholder="contraseña">
        <input type="submit" value="Enviar">
    </form>
</body>
</html>


<?php

if(isset($_POST['nom']) && isset($_POST['contrasenya'])){

        echo 'Usuario identificado';

    }else{

        echo 'Credenciales inválidas';
        
    }

//recoger los dato del formulario, saldra dependiendo de lo que sea, si el formulario utilizo el metodo post, utilizare en el echo el $_post, y si utilizo el get en el formulario pues utilizamos el get en el echo.

echo $_POST['nom'];

echo '<br>';

echo $_POST['contrasenya'];


?>