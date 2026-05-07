<?php
echo "Crea una función convertirAMayusculas que reciba un texto y lo devuelva en mayúsculas.<br/>";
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
        $resultado = convertirAMayusculas($texto);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 15</title>
</head>

<body>
    <h1>EJERCICIO 15</h1>
    
    <form action="" method="post">
        <label for="texto">
            INTRODUCE EL TEXTO A CONVERTIR:</br>
            <textarea name="texto" id="texto" rows="4" cols="50"><?php echo htmlspecialchars($texto); ?></textarea>
            </br>
            <?php if (isset($errores["texto"])) echo "<span style='color:red;'>{$errores["texto"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="CONVERTIR A MAYÚSCULAS">
    </form>

    <br>

    <?php if ($resultado !== null): ?>
        <p><strong>RESULTADO EN MAYÚSCULAS:</strong></p>
        <p><?php echo htmlspecialchars($resultado); ?></p>
    <?php endif; ?>

</body>
</html>