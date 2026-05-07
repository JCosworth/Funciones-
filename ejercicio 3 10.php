<?php
echo "Crea una función convertirSegundos que reciba una cantidad de segundos y lo convierta a <br/>";
echo "horas, minutos y segundos <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$segundos = "";
$r = null;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $segundos = $_POST["segundos"] ?? "";
    $segundos = filter_var($segundos, FILTER_SANITIZE_NUMBER_INT);
    
    if (filter_var($segundos, FILTER_VALIDATE_INT) === false){
        $errores["segundos"] = "FORMATO NO VALIDO, SOLAMENTE NUMEROS ENTEROS";
    }

    if (empty($errores)){
        $r = convertirSegundos ((int)$segundos);
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 10</title>
</head>

<body>
    <h1>EJERCICIO 10</h1>
    
    <form action="" method="post">
        <label for="segundos">
            INTRODUCE LOS SEGUNDOS:</br>
            <input type="text" name="segundos" id="segundos" value="<?php echo htmlspecialchars($segundos ?? "");?>"/></br>
            <?php if (isset($errores["segundos"])) echo "<span>{$errores["segundos"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="CONVERTIR A HORAS, MINUTOS Y SEGUNDOS">
    </form>
    <p><?php if (isset($r)){
        echo "$segundos segundos, equivalen a: </br>
        $r";
        }
    ?></p>
</body>
</html>