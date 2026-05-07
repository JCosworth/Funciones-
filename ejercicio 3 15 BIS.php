<?php
echo "Crea una función convertirAMinusculas que reciba un texto y lo devuelva en minúsculas.<br/>";
echo "<br />";

require_once 'funciones.php';

$texto = "";
$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $texto = $_POST["texto"] ?? "";
    
    if (empty(trim($texto))) {
        $errores["texto"] = "POR FAVOR, ESCRIBE ALGO PARA CONVERTIR.";
    }

    if (empty($errores)) {
        $resultado = convertirAMinusculas($texto);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 15 bis</title>
</head>

<body>
    <h1>EJERCICIO 15 bis</h1>
    
    <form action="" method="post">
        <label for="texto">
            INTRODUCE EL TEXTO A CONVERTIR:</br>
            <textarea name="texto" id="texto" rows="4" cols="50"><?php echo htmlspecialchars($texto); ?></textarea>
            </br>
            <?php if (isset($errores["texto"])) echo "<span style='color:red;'>{$errores["texto"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="CONVERTIR A MINÚSCULAS">
    </form>

    <br>

    <?php if ($resultado !== null): ?>
        <p><strong>RESULTADO EN MINÚSCULAS:</strong></p>
        <p><?php echo htmlspecialchars($resultado); ?></p>
    <?php endif; ?>

</body>
</html>