<?php
echo "Crea una función convertirBinario que reciba un número y lo convierta a binario. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$num = "";
$resultado = null;

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $num = $_POST['num'] ?? "";
        $num = filter_var($num, FILTER_SANITIZE_NUMBER_INT);

        if (filter_var($num, FILTER_VALIDATE_INT) === false){
            $errores["formato"] = "SOLO NÚMEROS ENTEROS";
        }
        if (empty($errores)){
            $resultado = convertirBinario((int)$num);
        }
    }
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7</title>
</head>

<body>
    <h1>EJERCICIO 7</h1>
    
    <form action="" method="post">
        <label for="num">
            INTRODUCE UN NÚMERO:</br>
            <input type="text" name="num" id="num" value="<?php echo htmlspecialchars($num ?? "");?>"/>
            <?php if (isset($errores["formato"])) echo "<span>{$errores["formato"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="BINARIO">
    </form>
    <p><?php if (isset($resultado)) echo $resultado?></p>
</body>
</html>