<?php
echo "Crea una función PromedioTexto que reciba una cadena de números separados por guiones y devuelva el promedio.<br/>";
echo "<br />";

require_once 'funciones.php';

$cadenaInput = "";
$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cadenaInput = trim($_POST["cadena"] ?? "");
    
    if (empty($cadenaInput)) {
        $errores["cadena"] = "INTRODUCE UNA CADENA DE NÚMEROS.";
    } elseif (!preg_match('/^\d+(-\d+)*$/',$cadenaInput)){
        $errores["cadena"] = "NUMEROS SEGUIDOS DE GUIONES.";
    }
    

    // 3. Si ha pasado los dos escudos, hacemos la conversión
    if (empty($errores)) {
        $resultado = promedioTexto($cadenaInput);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 17</title>
</head>

<body>
    <h1>EJERCICIO 17</h1>
    
    <form action="" method="post">
        <label for="cadena">
            INTRODUCE NÚMEROS SEGUIDOS POR GUIONES:</br>
            <input type="text" name="cadena" id="cadena" placeholder="1-2-3" value="<?php echo htmlspecialchars($cadenaInput); ?>">
            </br>
            <?php if (isset($errores["cadena"])) echo "<span style='color:red;'>{$errores["cadena"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="CALCULAR PROMEDIO">
    </form>

    <br>

    <?php if ($resultado !== null): ?>
        <p><strong>PROMEDIO:</strong></p>
        <p><?php echo $resultado; ?></p>
    <?php endif; ?>

</body>
</html>