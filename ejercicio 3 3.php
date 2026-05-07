<?php
echo "Crea una función mayorDeTres que reciba tres números y devuelva el mayor de ellos <br/>";
echo "<br />";

require_once "funciones.php";
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $n1 = $_POST["n1"] ?? "";
    $n1 = filter_var($n1, FILTER_SANITIZE_NUMBER_INT);
    $n2 = $_POST["n2"] ?? "";
    $n2 = filter_var($n2, FILTER_SANITIZE_NUMBER_INT);
    $n3 = $_POST["n3"] ?? "";
    $n3 = filter_var($n3, FILTER_SANITIZE_NUMBER_INT);

    if (filter_var($n1, FILTER_VALIDATE_INT)===false){
        $errores ["n1_no_valido"] = "Número no válido";
    }
    if (filter_var($n2, FILTER_VALIDATE_INT)===false){
        $errores ["n2_no_valido"] = "Número no válido";
    }
    if (filter_var($n3, FILTER_VALIDATE_INT)===false){
        $errores ["n3_no_valido"] = "Número no válido";
    }
    if (empty($errores)){
        $llamada = mayorDeTres((int)$n1, (int)$n2, (int)$n3);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
</head>

<body>
    <h1>EJERCICIO 3</h1>
    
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

        <label for="n3">
            Número 3:
            <input type="text" name="n3" id="n3" value="<?php echo htmlspecialchars($n3 ?? "");?>"/>
            <?php if (isset($errores["n3_no_valido"])) echo "<span>{$errores["n3_no_valido"]}</span>"?>
        </label>

        <br><br>
        
        <input type="submit" value="¿Cuál es mayor?">
    </form>
    <p><?php if (isset($llamada)) echo "El numero más grande de estos tres: </br>
    $n1</br>
    $n2</br>
    $n3</br>
    es el número: <b>$llamada</b>"?></p>
</body>
</html>