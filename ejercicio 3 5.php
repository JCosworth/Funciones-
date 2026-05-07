<?php
echo "Crea una función esPrimo que reciba un número y determine si es primo. <br/>";
echo "<br />";

require_once "funciones.php";
$errores = [];
$num = "";
$llamada = null;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $num = $_POST['num'] ?? "";
    $num = filter_var($num, FILTER_SANITIZE_NUMBER_INT);

    if (filter_var($num, FILTER_VALIDATE_INT)===false){
        $errores ["numero_no_valido"] = "Formato no válido";
    }
    if (empty($errores)){
        $llamada = esPrimo((int)$num);
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 5</title>
</head>

<body>
    <h1>EJERCICIO 5</h1>
    
    <form action="" method="post">
        <label for="num">
            Introduce el número para saber si es primo:</br>
            <input type="text" name="num" id="num" value="<?php echo htmlspecialchars($num ?? "");?>"/>
            <?php if (isset($errores["numero_no_valido"])) echo "<span>{$errores["numero_no_valido"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="NÚMERO">
    </form>
    <p><?php if (isset($llamada)) echo $llamada?></p>
</body>
</html>