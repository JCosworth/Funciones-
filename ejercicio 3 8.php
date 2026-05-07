<?php
echo "Crea una función ordenar que reciba una lista de números y los devuelva ordenados. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$num = "";
$resultado = null;

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $num = $_POST['num'] ?? "";
        $num = filter_var($num, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (empty(trim($num))){
            $errores["vacio"] = "Mete números";
        }else{
            $array = array_filter(explode(" ", trim($num)), "strlen");
            foreach($array as $cacho){
                if (!is_numeric($cacho)){
                    $errores["formato"] = "Separalos por espacios";
                    break;
                }
            }
        }
        if (empty($errores)){
            $resultado = ordenar($array);
        }
    }
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
</head>

<body>
    <h1>EJERCICIO 8</h1>
    
    <form action="" method="post">
        <label for="num">
            INTRODUCE NÚMEROS:</br>
            <input type="text" name="num" id="num" value="<?php echo htmlspecialchars($num ?? "");?>"/>
            <?php if (isset($errores["formato"])) echo "<span>{$errores["formato"]}</span>"?>
            <?php if (isset($errores["vacio"])) echo "<span>{$errores["vacio"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="ORDENAR">
    </form>
    <p><?php if (isset($resultado)){
        echo implode(", ", $resultado);
        }
    ?></p>
</body>
</html>