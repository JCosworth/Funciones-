<?php
echo "Crea una función numDiasMes que reciba un año y un número de mes y devuelva cuantos días tiene. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$mes = "";
$anyo = "";
$r = null;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $mes = $_POST["mes"] ?? "";
    $mes = filter_var($mes, FILTER_SANITIZE_NUMBER_INT);
    $anyo = $_POST["anyo"] ?? "";
    $anyo = filter_var($anyo, FILTER_SANITIZE_NUMBER_INT);
    
    if (filter_var($mes, FILTER_VALIDATE_INT) === false || $mes < 1 || $mes > 12){
        $errores["mes"] = "Solamente números entre 1 y 12";
    }
    if (filter_var($anyo, FILTER_VALIDATE_INT) === false){
        $errores["anyo"] = "Introduce un año válido";
    }

    if (empty($errores)){
        $r = numDiasMes((int)$mes, (int)$anyo);
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
</head>

<body>
    <h1>EJERCICIO 9</h1>
    
    <form action="" method="post">
        <label for="anyo">
            INTRODUCE EL AÑO:</br>
            <input type="text" name="anyo" id="anyo" value="<?php echo htmlspecialchars($anyo ?? "");?>"/></br>
            <?php if (isset($errores["anyo"])) echo "<span>{$errores["anyo"]}</span>"?>
        </label>
        
        <br><br>

        <label for="mes">
            INTRODUCE EL MES:</br>
            <input type="text" name="mes" id="mes" value="<?php echo htmlspecialchars($mes ?? "");?>"/></br>
            <?php if (isset($errores["mes"])) echo "<span>{$errores["mes"]}</span>"?>
        </label>

        <br><br>
        
        <input type="submit" value="DIAS DEL MES">
    </form>
    <p><?php if (isset($r)){
        echo "El mes $mes del año $anyo tiene $r días";
        }
    ?></p>
</body>
</html>