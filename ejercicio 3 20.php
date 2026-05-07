<?php
echo "Crea una función contarVocales que reciba un texto y cuente cuántas vocales tiene.<br/>";
echo "<br />";

require_once 'funciones.php';

$textoInput = "";
$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $textoInput = $_POST["texto"] ?? "";
    
    if (empty(trim($textoInput))) {
        $errores["texto"] = "POR FAVOR, ESCRIBE UN TEXTO PARA CONTAR SUS VOCALES.";
    }

    if (empty($errores)) {
        $resultado = contarVocales($textoInput);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 20</title>
</head>

<body>
    <h1>EJERCICIO 20</h1>
    
    <form action="" method="post">
        <label for="texto">
            INTRODUCE UN TEXTO:</br>
            <textarea name="texto" id="texto" ><?php echo htmlspecialchars($textoInput); ?></textarea>
            </br>
            <?php if (isset($errores["texto"])) echo "<span style='color:red;'>{$errores["texto"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="CONTAR VOCALES">
    </form>

    <br>

    <?php if ($resultado !== null): ?>
        <p><strong>RESULTADO:</strong></p>
        <p>El texto contiene <strong><?php echo $resultado; ?></strong> vocales.</p>
    <?php endif; ?>

</body>
</html>