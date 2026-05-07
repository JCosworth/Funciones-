<?php
echo "Crea una función tablaMultiplicar que reciba un número y devuelva su tabla de multiplicar. <br/>";
echo "<br />";

require_once "funciones.php";
$errores = [];
$tabla = "";
$llamada = null;

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $tabla = $_POST['tabla'] ?? "";
    $tabla = filter_var($tabla, FILTER_SANITIZE_NUMBER_INT);

    if (filter_var($tabla, FILTER_VALIDATE_INT)===false){
        $errores ["tabla_no_valida"] = "Formato no válido";
    }
    if (empty($errores)){
        $llamada = tablaMultiplicar((int)$tabla);
    }
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
</head>

<body>
    <h1>EJERCICIO 4</h1>
    
    <form action="" method="post">
        <label for="tabla">
            Introduce el número para saber su tabla:</br>
            <input type="text" name="tabla" id="tabla" value="<?php echo htmlspecialchars($tabla ?? "");?>"/>
            <?php if (isset($errores["tabla_no_valida"])) echo "<span>{$errores["tabla_no_valida"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="TABLA">
    </form>
    <p><?php if (isset($llamada)) echo $llamada?></p>
</body>
</html>