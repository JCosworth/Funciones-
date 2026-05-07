<?php
echo "Crea una función generarSorteo que reciba el limite mínimo y máximo y genere un número <br/>";
echo "aleatorio para el sorteo de un evento. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$min = "";
$max = "";
$sorteo = null;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $min = $_POST["min"] ?? "";
    $min = filter_var($min, FILTER_SANITIZE_NUMBER_INT);

    $max = $_POST["max"] ?? "";
    $max = filter_var($max, FILTER_SANITIZE_NUMBER_INT);
    
    if (filter_var($min, FILTER_VALIDATE_INT) === false){
        $errores["min"] = "INTRODUCE UN NÚMERO ENTERO";
    }

    if (filter_var($max, FILTER_VALIDATE_INT) === false){
        $errores["max"] = "INTRODUCE UN NÚMERO ENTERO";
    }

    if (empty($errores)){
        $sorteo = generarSorteo((int)$min, (int)$max);
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 13</title>
</head>

<body>
    <h1>EJERCICIO 13</h1>
    
    <form action="" method="post">
        <label for="min">
            INTRODUCE UN NÚMERO:</br>
            <input type="text" name="min" id="min" value="<?php echo htmlspecialchars($min ?? "");?>"/></br>
            <?php if (isset($errores["min"])) echo "<span>{$errores["min"]}</span>"?>
        </label>
        
        <br><br>

        <label for="max">
            INTRODUCE UN NUMERO MAYOR QUE EL PRIMERO:</br>
            <input type="text" name="max" id="max" value="<?php echo htmlspecialchars($max ?? "");?>"/></br>
            <?php if (isset($errores["max"])) echo "<span>{$errores["max"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="SORTEAR: ">
    </form>
    <p><?php if (isset($sorteo)){
        echo "EL NÚMERO GANADOR ES: </br>
        $sorteo";
        }
    ?></p>
</body>
</html>