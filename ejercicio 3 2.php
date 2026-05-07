<?php
echo "Crea una función areaCirculo que reciba el radio de un círculo y calcule el área <br/>";
echo "<br />";

require_once "funciones.php";
$errores = [];
$radio = "";
$llamada = null;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $radio = $_POST["radio"] ?? "";
    $radio = filter_var($radio, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    if (filter_var($radio, FILTER_VALIDATE_FLOAT) === false){
        $errores["radio_no_valido"] = "El radio no es un número válido.";
    }    
    if (empty($errores)){
        $llamada = areaCirculo((float)$radio);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2</title>
</head>

<body>
    <h1>EJERCICIO 2</h1>
    
    <form action="" method="post">
        <label for="radio">
            Radio del circulo:
            <input type="text" name="radio" id="radio" value="<?php echo htmlspecialchars($radio ?? "");?>"/>
            <?php if (isset($errores["radio_no_valido"])) echo "<span>{$errores["radio_no_valido"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="Calcular">
    </form>
    <p><?php if (isset($llamada)) echo "RESULTADO = El area del circulo con radio $radio es: </br>
        A = π X $radio al cuadrado = <b>" . round($llamada, 1) . "</b>"?></p>
</body>
</html>