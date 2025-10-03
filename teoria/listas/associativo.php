<?php


$alumno = [

    'nombre' => 'Juan',
    'apellido' => 'Pérez',
    'edad' => 21,
    'curso'=> 'DAW2',
    'inteligente' => true

];

//var_dump($alumno); -- Para ver todo con detalle
print_r($alumno); //Para ver el array mas sencillo
//echo para cosas sencillas, no array asociativas o multidimensionales


//Para mostrar una cosa en especifico de nuestro array
echo $alumno['nombre']; //Juan
echo $alumno['edad']; //21
echo $alumno['inteligente']; //1 (true)


//añadir un elemento
$alumno['email'] = 'juan.perez@example.com';

echo'<br><br';
print_r($alumno);

//recorrer con un foreach
foreach($alumno as $clave => $valor){
    echo"<h1>$clave: $valor</h1>";
}


?>