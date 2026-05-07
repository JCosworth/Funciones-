<?php
echo "Crea una función mayorLongitud que reciba dos cadenas y determine cuál es la que tiene mayor longitud.<br/>";
echo "<br />";

require_once 'funciones.php';

$cadena1Input = "";
$cadena2Input = "";
$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cadena1Input = $_POST["cadena1"] ?? "";
    $cadena2Input = $_POST["cadena2"] ?? "";
    
    if (empty(trim($cadena1Input))) {
        $errores["cadena1"] = "LA PRIMERA CADENA NO PUEDE ESTAR VACÍA.";
    }
    
    if (empty(trim($cadena2Input))) {
        $errores["cadena2"] = "LA SEGUNDA CADENA NO PUEDE ESTAR VACÍA.";
    }

    if (empty($errores)) {
        $resultado = mayorLongitud($cadena1Input, $cadena2Input);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 19</title>
</head>

<body>
    <h1>EJERCICIO 19</h1>
    
    <form action="" method="post">
        <label for="cadena1">
            INTRODUCE LA PRIMERA CADENA:</br>
            <input type="text" name="cadena1" id="cadena1" value="<?php echo htmlspecialchars($cadena1Input); ?>">
            </br>
            <?php if (isset($errores["cadena1"])) echo "<span style='color:red;'>{$errores["cadena1"]}</span>"?>
        </label>
        
        <br><br>

        <label for="cadena2">
            INTRODUCE LA SEGUNDA CADENA:</br>
            <input type="text" name="cadena2" id="cadena2" value="<?php echo htmlspecialchars($cadena2Input); ?>">
            </br>
            <?php if (isset($errores["cadena2"])) echo "<span style='color:red;'>{$errores["cadena2"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="COMPARAR LONGITUD">
    </form>

    <br>

    <?php if ($resultado !== null): ?>
        <p><strong>RESULTADO:</strong></p>
        <p><?php echo htmlspecialchars($resultado); ?></p>
    <?php endif; ?>

</body>
</html>