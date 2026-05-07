<?php
echo "Crea una función numeroRepeticiones que reciba una letra y un texto y cuente cuántas veces aparece.<br/>";
echo "<br />";

require_once 'funciones.php';

$letraInput = "";
$textoInput = "";
$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $letraInput = $_POST["letra"] ?? "";
    $textoInput = $_POST["texto"] ?? "";
    
    if (mb_strlen(trim($letraInput)) !== 1) {
        $errores["letra"] = "DEBES INTRODUCIR EXACTAMENTE UNA LETRA.";
    }

    if (empty(trim($textoInput))) {
        $errores["texto"] = "EL TEXTO NO PUEDE ESTAR VACÍO.";
    }

    if (empty($errores)) {
        $resultado = numeroRepeticiones($letraInput, $textoInput);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 21</title>
</head>

<body>
    <h1>EJERCICIO 21</h1>
    
    <form action="" method="post">
        <label for="letra">
            LETRA A BUSCAR:</br>
            <input type="text" name="letra" id="letra" maxlength="1" size="2" value="<?php echo htmlspecialchars($letraInput); ?>">
            </br>
            <?php if (isset($errores["letra"])) echo "<span style='color:red;'>{$errores["letra"]}</span>"?>
        </label>
        
        <br><br>

        <label for="texto">
            TEXTO DONDE BUSCAR:</br>
            <textarea name="texto" id="texto" rows="4" cols="50"><?php echo htmlspecialchars($textoInput); ?></textarea>
            </br>
            <?php if (isset($errores["texto"])) echo "<span style='color:red;'>{$errores["texto"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="CONTAR REPETICIONES">
    </form>

    <br>

    <?php if ($resultado !== null): ?>
        <p>
            La letra "<strong><?php echo htmlspecialchars($letraInput); ?></strong>" 
            aparece <strong><?php echo $resultado; ?></strong> veces en el texto.
        </p>
    <?php endif; ?>

</body>
</html>