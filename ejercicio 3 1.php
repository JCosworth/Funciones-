<?php
echo "Crea una función suma que reciba dos números y devuelva su suma. Utiliza la función en un <br/>";
echo "script que reciba dos números y muestre el resultado. <br />";
echo "<br />";

require_once "funciones.php";
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $n1 = $_POST["n1"] ?? "";
    $n1 = filter_var($n1, FILTER_SANITIZE_NUMBER_INT);
    $n2 = $_POST["n2"] ?? "";
    $n2 = filter_var($n2, FILTER_SANITIZE_NUMBER_INT);

    if (filter_var($n1, FILTER_VALIDATE_INT)===false){
        $errores ["n1_no_valido"] = "Número no válido";
    }
    if (filter_var($n2, FILTER_VALIDATE_INT)===false){
        $errores ["n2_no_valido"] = "Número no válido";
    }
    if (empty($errores)){
        $llamada = sumar((int)$n1, (int)$n2);
    }
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
</head>

<body>
    <h1>EJERCICIO 1</h1>
    
    <form action="" method="post">
        <label for="n1">
            Número 1:
            <input type="text" name="n1" id="n1" value="<?php echo htmlspecialchars($n1 ?? "");?>"/>
            <?php if (isset($errores["n1_no_valido"])) echo "<span>{$errores["n1_no_valido"]}</span>"?>
        </label>
        
        <br><br>
        
        <label for="n2">
            Número 2:
            <input type="text" name="n2" id="n2" value="<?php echo htmlspecialchars($n2 ?? "");?>"/>
            <?php if (isset($errores["n2_no_valido"])) echo "<span>{$errores["n2_no_valido"]}</span>"?>
        </label>

        <br><br>
        
        <input type="submit" value="Sumar">
    </form>
    <p><?php if (isset($llamada)) echo "RESULTADO = <b>$llamada</b>"?></p>
</body>
</html>