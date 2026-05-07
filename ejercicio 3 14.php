<?php
echo "Crea una función mediaNotas que reciba un array multidimensional de alumnos y sus notas <br/>";
echo "(p.ej., [“Ana” => [7, 5, 8], “Luis” =>[3, 5, 5], “Eva” => [1, 4, 10] ]). La función debe calcular y <br/>";
echo "devolver la nota media de cada alumno y la nota media de la clase. <br/>";
echo "<br />";

require_once 'funciones.php';

$errores = [];
$resultados = null;
$alumnos_saneados = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $alumnos_post = $_POST["alumnos"] ?? [];
    if (empty($alumnos_post)) {
        $errores["general"] = "No se han recibido datos.";
    } else {
        foreach ($alumnos_post as $nombre => $notas) {            
            $nombre_limpio = htmlspecialchars(trim($nombre));
            $notas_validas = [];
            foreach ($notas as $nota) {
                if (trim($nota) === "") continue;
                $nota_saneada = filter_var($nota, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                if (filter_var($nota_saneada, FILTER_VALIDATE_FLOAT) === false) {
                    $errores["notas_$nombre_limpio"] = "Las notas de $nombre_limpio deben ser números.";
                } else {
                    $notas_validas[] = (float)$nota_saneada;
                }
            }
            if (!empty($notas_validas)) {
                $alumnos_saneados[$nombre_limpio] = $notas_validas;
            }
        }
        if (empty($errores) && !empty($alumnos_saneados)) {
            $resultados = mediaNotas($alumnos_saneados);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 14</title>
</head>
<body>
    <h1>EJERCICIO 14</h1>
    
    <form action="" method="post">
        
        <label>
            NOTAS DE ANA:<br/>
            <input type="text" name="alumnos[Ana][]" placeholder="Nota 1">
            <input type="text" name="alumnos[Ana][]" placeholder="Nota 2">
            <input type="text" name="alumnos[Ana][]" placeholder="Nota 3">
            <input type="text" name="alumnos[Ana][]" placeholder="Nota 4">
        </label>
        <br><br>

        <label>
            NOTAS DE LUIS:<br/>
            <input type="text" name="alumnos[Luis][]" placeholder="Nota 1">
            <input type="text" name="alumnos[Luis][]" placeholder="Nota 2">
            <input type="text" name="alumnos[Luis][]" placeholder="Nota 3">
            <input type="text" name="alumnos[Luis][]" placeholder="Nota 4">
        </label>
        <br><br>

        <label>
            NOTAS DE EVA:<br/>
            <input type="text" name="alumnos[Eva][]" placeholder="Nota 1">
            <input type="text" name="alumnos[Eva][]" placeholder="Nota 2">
            <input type="text" name="alumnos[Eva][]" placeholder="Nota 3">
            <input type="text" name="alumnos[Eva][]" placeholder="Nota 4">
        </label>
        <br><br>

        <label>
            NOTAS DE JORGE:<br/>
            <input type="text" name="alumnos[Jorge][]" placeholder="Nota 1">
            <input type="text" name="alumnos[Jorge][]" placeholder="Nota 2">
            <input type="text" name="alumnos[Jorge][]" placeholder="Nota 3">
            <input type="text" name="alumnos[Jorge][]" placeholder="Nota 4">
        </label>
        <br><br>

        <input type="submit" value="CALCULAR MEDIAS">
    </form>

    <br>

    <?php if (!empty($errores)): ?>
        <p><strong>ERRORES:</strong></p>
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($resultados !== null): ?>
        <p>
            <strong>MEDIA GLOBAL DE LA CLASE: </strong> <?php echo $resultados["media_clase"]; ?> <br><br>
            
            <strong>MEDIAS POR ALUMNO:</strong><br>
            <?php foreach ($resultados["medias_alumnos"] as $nombre => $media): ?>
                <?php echo "$nombre: $media"; ?><br>
            <?php endforeach; ?>
        </p>
    <?php endif; ?>

</body>
</html>