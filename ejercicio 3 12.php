<?php
echo "Crea una función intercambioReferencia que reciba dos números por referencia y los <br/>";
echo "intercambie. Luego, muestra los valores antes y después de llamar a la función. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$n1 = "";
$n2 = "";
$n1_a = null;
$n2_a = null;
$inter = false;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $n1 = $_POST["n1"] ?? "";
    $n1 = filter_var($n1, FILTER_SANITIZE_NUMBER_INT);

    $n2 = $_POST["n2"] ?? "";
    $n2 = filter_var($n2, FILTER_SANITIZE_NUMBER_INT);
    
    if (filter_var($n1, FILTER_VALIDATE_INT) === false){
        $errores["n1"] = "INTRODUCE UN NÚMERO ENTERO";
    }

    if (filter_var($n2, FILTER_VALIDATE_INT) === false){
        $errores["n2"] = "INTRODUCE UN NÚMERO ENTERO";
    }

    if (empty($errores)){
        $n1 = (int)$n1;
        $n2 = (int)$n2;

        $n1_a = $n1;
        $n2_a = $n2;

        intercambioReferencia($n1, $n2);
        $inter = true;
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12</title>
</head>

<body>
    <h1>EJERCICIO 12</h1>
    
    <form action="" method="post">
        <label for="n1">
            INTRODUCE LA PRIMERA REFERENCIA:</br>
            <input type="text" name="n1" id="n1" value="<?php echo htmlspecialchars($n1 ?? "");?>"/></br>
            <?php if (isset($errores["n1"])) echo "<span>{$errores["n1"]}</span>"?>
        </label>
        
        <br><br>

        <label for="n2">
            INTRODUCE LA SEGUNDA REFERENCIA:</br>
            <input type="text" name="n2" id="n2" value="<?php echo htmlspecialchars($n2 ?? "");?>"/></br>
            <?php if (isset($errores["n2"])) echo "<span>{$errores["n2"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="INTERCAMBIO: ">
    </form>
    <p><?php if (isset($inter) && $inter === true){
        echo "La Referencia 1 valía $n1_a <br/>";
        echo "La Referencia 1 vale ahora $n1 <br/>";
        echo "La Referencia 2 valía $n2_a <br/>";
        echo "La Referencia 2 vale ahora $n2 <br/>";
       }
    ?></p>
</body>
</html>