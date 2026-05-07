<?php
echo "Crea una función cambioFormatoFecha que reciba una fecha en formato dd-mm-yyyy y la convierta a yyyy/mm/dd.<br/>";
echo "<br />";

require_once 'funciones.php';

$fechaInput = "";
$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fechaInput = $_POST["fecha"] ?? "";
    
    if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $fechaInput)) {
        $errores["fecha"] = "EL FORMATO DEBE SER DD-MM-YYYY (ejemplo: 25-12-2024).";
    } else {
        $partes = explode('-', $fechaInput);
        $dia = (int)$partes[0];
        $mes = (int)$partes[1];
        $anio = (int)$partes[2];

        // checkdate requiere el orden: mes, día, año
        if (!checkdate($mes, $dia, $anio)) {
            $errores["fecha"] = "ESA FECHA NO EXISTE EN EL CALENDARIO.";
        }
    }

    // 3. Si ha pasado los dos escudos, hacemos la conversión
    if (empty($errores)) {
        $resultado = cambioFormatoFecha($fechaInput);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 16</title>
</head>

<body>
    <h1>EJERCICIO 16</h1>
    
    <form action="" method="post">
        <label for="fecha">
            INTRODUCE UNA FECHA (DD-MM-YYYY):</br>
            <input type="text" name="fecha" id="fecha" placeholder="27-04-2026" value="<?php echo htmlspecialchars($fechaInput); ?>">
            </br>
            <?php if (isset($errores["fecha"])) echo "<span style='color:red;'>{$errores["fecha"]}</span>"?>
        </label>
        
        <br><br>
        
        <input type="submit" value="CAMBIAR FORMATO">
    </form>

    <br>

    <?php if ($resultado !== null): ?>
        <p><strong>FECHA CONVERTIDA:</strong></p>
        <p><?php echo htmlspecialchars($resultado); ?></p>
    <?php endif; ?>

</body>
</html>