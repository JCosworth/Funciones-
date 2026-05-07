<?php
echo "Crea una función promedio que reciba una lista de números y devuelva el promedio. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$numCadena = "";
$resultado = null;

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $numCadena = $_POST['num'] ?? "";
        $numCadena = filter_var($numCadena, FILTER_SANITIZE_SPECIAL_CHARS);

        if(empty(trim($numCadena))){
            $errores["vacio"] = "Pon un número";
        }else{
            $array = explode(" ", $numCadena);
            foreach($array as $cacho){
                if(!is_numeric($cacho)){
                    $errores["formato"] = "Solo números separados por espacios.";
                    break;
                }
            }
        }
        if (empty($errores)){
            $resultado = promedio($array);
        }
    }
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
</head>

<body>
    <h1>EJERCICIO 6</h1>
    
    <form action="" method="post">
        <label for="num">
            Introduce numeros separados por espacios:</br>
            <input type="text" name="num" id="num" value="<?php echo htmlspecialchars($numCadena ?? "");?>"/>
            <?php if (isset($errores["vacio"])) echo "<span>{$errores["vacio"]}</span>"?>
            <?php if (isset($errores["formato"])) echo "<span>{$errores["formato"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="PROMEDIO">
    </form>
    <p><?php if (isset($resultado)) echo $resultado?></p>
</body>
</html>