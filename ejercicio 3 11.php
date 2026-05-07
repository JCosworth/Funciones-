<?php
echo "Crea una función obtenerDivisores que reciba un número y determine cuantos divisores tiene <br/>";
echo "y los muestre. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$num = "";
$r = null;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $num = $_POST["num"] ?? "";
    $num = filter_var($num, FILTER_SANITIZE_NUMBER_INT);
    
    if (filter_var($num, FILTER_VALIDATE_INT) === false){
        $errores["num"] = "SOLAMENTE NUMEROS ENTEROS";
    }

    if (empty($errores)){
            $r = obtenerDivisores((int)$num);
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 11</title>
</head>

<body>
    <h1>EJERCICIO 11</h1>
    
    <form action="" method="post">
        <label for="num">
            INTRODUCE UN NUMERO ENTERO PARA SABER SUS DIVISORES:</br>
            <input type="text" name="num" id="num" value="<?php echo htmlspecialchars($num ?? "");?>"/></br>
            <?php if (isset($errores["num"])) echo "<span>{$errores["num"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="LOS DIVISORES SON: ">
    </form>
    <p><?php if (isset($r)){
        echo implode(", ", $r);
        }
    ?></p>
</body>
</html>