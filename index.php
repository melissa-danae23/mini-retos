<?php
// Sem1 dia 1 de mini retos 
echo ❝Hola mundo, soy Melissa ❞ 
?>


<?php
// sem1 dia 2 de miniretos
 //variables
$nombre "vikingo";
$arma "espada";
$misiones -12;
$essoldado-true;
echo "nombre" $nombre "<br>";
 echo "arma" $arma. "<br>";
echo "misiones". $misiones. "<br>";
echo "¿es soldado? " $essoldado. "<br>";

//constantes
define("PI", 3.1416);
echo "el valor de pi es: " . PI;
?>


<?php
// sem1 dia 3 de miniretos
//rectangulo

// Definimos las variables para la base y la altura del rectángulo.
   $base 15;
   $altura 8;

// 
$area= $base * $altura;

// mostrar el resultado en pantalla
echo "La base del rectángulo: "  .  "$base. metros. <br>";
echo " La altura del rectangulo " . "$altura. metros. <br>";
echo "El área del rectángulo: " . "$area. metros cuadrados. <br>";
?>

<?php
// semidia 4 de miniretos

$puntuacion 85;

if ($puntuacion >= 70) {
   echo "¡Misión Aprobada!";

} else {

echo "Misión Reprobada.";

}
?>

<?php
// sem1 dia 5 de miniretos

    for ($i = 1; $i <= 10; $i++) {
       echo $i. "<br>";
    }
?>

<?php
// semi dia 6 de miniretos
 function presentacion($nombre, $rango) {

       echo "Soy" . $nombre . "de rango" . $rango . ", listo para la batalla.";

    }

    // Llamamos a la función y le pasamos los valores para el nombre y el rango.
    presentacion("estrella", "coronel");
?>


<?php
//sem2 dial de miniretos
$soldados = [
["nombre" => "melissa", "rango" => "Sargento"],
["nombre" => "venus", "rango" => "Teniente"],
["nombre" => "nuro", "rango" => "Cabo"],
["nombre" => "softo", "rango" => "General"],
["nombre" => "nedro", "rango" => "Aprendiz"]
];


foreach ($soldados as $soldado) {

echo "Nombre:" . $soldado["nombre"]." | Rango: ". $soldado["rango"] . "<br>";

}

?>

<?php
//sem2 dia2 de miniretos.
      if ($_SERVER["REQUEST_METHOD"] "POST") {

        $nombre $_POST['nombre'];
        $edad $_POST['edad'];
        $arma $_POST['arma'];

        echo "<h2>Datos de Soldado Recibidos</h2>";
        echo "Nombre:" .htmlspecialchars($nombre). "<br>";
        echo "Edad: " .htmlspecialchars($edad). "<br>";
        echo "Arma Favorita:" .htmlspecialchars($arma). "<br>";

    }else {

        echo "Acceso denegado. Por favor, usa el formulario para enviar datos.";
    }
?>