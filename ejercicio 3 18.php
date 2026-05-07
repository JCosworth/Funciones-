<?php
echo "Crea una función contarPalabras que reciba una frase y devuelva el número de palabras que tiene. <br/>";
echo "<br />";

require_once 'funciones.php';

$fraseInput = "";
$resultadof = null;
$resultadom = null;
$eerrores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $fraseInput = $_POST["frase"] ?? "";

    
    if (empty(trim($fraseInput))){
        $errores["frase"] = "ESCRIBE UNA FRASE.";
    }
    
    if (empty($errores)){
        $resultadof = contarPalabras($fraseInput);
        $resultadom = contarPalabrasManual($fraseInput);
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 18</title>
</head>

<body>
    <h1>EJERCICIO 18</h1>
    
    <form action="" method="post">
        <label for="frase">
            INTRODUCE UNA FRASE:</br>
            <input type="text" name="frase" id="frase" value="<?php echo htmlspecialchars($fraseInput); ?>"/></br>
            <?php if (isset($errores["frase"])) echo "<span>{$errores["frase"]}</span>"?>
        </label>
        
        <br><br>

        <input type="submit" value="CONTAR PALABRAS: ">
    </form>
    <?php if ($resultadof !== null && $resultadom !== null):?>
    <p>RESULTADOS: </p>
    <ul>
        <li>FUNCION: <?php echo $resultadof; ?> palabras.</li>
        <li>MANUAL: <?php echo $resultadom; ?> palabras.</li>
    </ul>
    <?php endif; ?>
</body>
</html>