<?php
//1
function sumar (int $n1, int $n2) : int{
    return $n1 + $n2;
}
?>

<?php
//2
function areaCirculo (float $radio) : float {
    $area = pi() * ($radio * $radio); 
    return $area;
}
?>

<?php
//3
function mayorDeTres (int $n1, int $n2, int $n3) : int {
    $mayor = max ($n1, $n2, $n3); 
    return $mayor;
}
?>

<?php
//4
function tablaMultiplicar (int $tabla) : string {
    $resultado = "<ul>";

    for ($i=0;$i<=10;$i++){
        $resultado .= "<li>$tabla x $i = ".($tabla*$i)."</li>";
    }

    $resultado .= "</ul>";

    return $resultado;
}
?>

<?php
//5
function esPrimo (int $n) : string {
    if ($n < 2){
        return "NO PRIMO";
    }
    $primo = true;

    for ($i=2;$i<$n;$i++){
        if ($n % $i == 0){
            $primo = false;
            break;
        }
    }

    if ($primo){
        return "PRIMO";
    }else{
        return "NO PRIMO";
    }
}
?>

<?php
//6
function promedio (array $numeros) : float {
    if(empty ($numeros)){
        $resultado = 0;
    }else{
        $resultado = array_sum($numeros)/count($numeros);
    }
    return $resultado;
}
?>

<?php
//7
function convertirBinario (int $num) : string {
    $negativo = $num < 0;
    $num = abs($num);

    $binario = "";
    do{
        $resto = $num%2;
        $binario .= $resto;
        $num = intdiv($num, 2);
    }while($num !=0);

    $resultado = strrev($binario);

    return $negativo ? "-" . $resultado : $resultado;
}
?>

<?php
//8
function ordenar (array $num) : array {
    sort ($num, SORT_NUMERIC);
    return $num;
}
?>

<?php
//9
function numDiasMes (int $mes, int $anyo):int{
    switch($mes){
        case 1:
        case 3:
        case 5:
        case 7:
        case 8:
        case 10:
        case 12:
            $dias = 31;
            break;
        case 4:
        case 6:
        case 9:
        case 11:
            $dias = 30;
            break;
        case 2:
            if ($anyo % 4 == 0 && !($anyo % 100 == 0 && $anyo % 400 !=0)){
                $bisiesto = true;
            }else{
                $bisiesto = false;
            }
        if ($bisiesto){
            $dias = 29;
        }else{
            $dias = 28;
        }
        break;
        default:
            $dias = 0;
    }
    return $dias;
}
?>

<?php
//10
function convertirSegundos (int $seg):string{
    $min = intdiv($seg,60);
    $seg = $seg % 60;
    $hor = intdiv($min,60);
    $min = $min % 60;
    return sprintf("%02d horas, %02d minutos y %02d segundos", $hor, $min, $seg);
}
?>

<?php
//11
function obtenerDivisores (int $num):array{
    $divisores=[];
    for($i=1;$i<=$num;$i++){
        if($num % $i == 0){
            $divisores[] = $i;
        }
    }
    return $divisores;
}
?>

<?php
//12
function intercambioReferencia (&$n1, &$n2):void{
    $aux = $n1;
    $n1 = $n2;
    $n2 = $aux;
}
?>

<?php
//13
function generarSorteo (int $min, int $max):int{
    return random_int($min, $max);
}
?>

<?php
// 14
function mediaNotas(array $alumnos): array {
    $resultado = [
        "medias_alumnos" => [],
        "media_clase" => 0
    ];
    $sumaTotalClase = 0;
    $numeroDeAlumnos = count($alumnos);
    if ($numeroDeAlumnos === 0) {
        return $resultado;
    }
    foreach ($alumnos as $nombre => $notas) {
        $cantidadNotas = count($notas);   
        $mediaAlumno = ($cantidadNotas > 0) ? array_sum($notas) / $cantidadNotas : 0;
        $resultado["medias_alumnos"][$nombre] = round($mediaAlumno, 2);
        $sumaTotalClase += $mediaAlumno;
    }
    $resultado["media_clase"] = round($sumaTotalClase / $numeroDeAlumnos, 2);
    return $resultado;
}
?>

<?php
// 15
function convertirAMayusculas(string $texto): string {
    return strtoupper($texto);
}
?>

<?php
// 15 bis
function convertirAMinusculas(string $texto): string {
    return strtolower($texto);
}
?>

<?php
// 16
function cambioFormatoFecha(string $fecha): string {
    $partes = explode('-', $fecha);
    $partesInvertidas = array_reverse($partes);
    return implode('/', $partesInvertidas);
}
?>

<?php
// 17
function promedioTexto(string $cadena): float {
    $numeros = explode('-', $cadena);
    $cantidad = count($numeros);
    if ($cantidad === 0 || ($cantidad === 1 && trim($numeros[0]) === "")){
        return 0.0;
    }
    $suma = array_sum($numeros);
    return $suma / $cantidad;
}
?>

<?php
// 18
function contarPalabras(string $frase): int {
    return str_word_count($frase, 0, 'áéíóúÁÉÍÓÚñÑüÜ');
}
?>

<?php
// 18 - Opción B
function contarPalabrasManual(string $frase): int {
    $fraseLimpia = trim($frase);
    if ($fraseLimpia === "") {
        return 0;
    }
    $trozos = explode(" ", $fraseLimpia);
    $contador = 0;
    foreach ($trozos as $trozo) {
        if (trim($trozo) !== "") {
            $contador++;
        }
    }
    return $contador;
}
?>

<?php
// 19
function mayorLongitud(string $cadena1, string $cadena2): string {
    $longitud1 = strlen($cadena1);
    $longitud2 = strlen($cadena2);

    if ($longitud1 > $longitud2) {
        return "La primera cadena es mayor: '$cadena1' ($longitud1 caracteres).";
    } elseif ($longitud2 > $longitud1) {
        return "La segunda cadena es mayor: '$cadena2' ($longitud2 caracteres).";
    } else {
        return "¡Empate! Ambas miden lo mismo ($longitud1 caracteres).";
    }
}
?>

<?php
// 20
function contarVocales(string $texto): int {
    $cantidad = preg_match_all('/[aeiouáéíóúü]/iu', $texto);
    return $cantidad;
}
?>

<?php
// 21
function numeroRepeticiones (string $letra, string $texto): int {
    $letraLimpia = mb_strtolower($letra);
    $textoLimpio = mb_strtolower($texto);
    return substr_count($textoLimpio, $letraLimpia);
}
?>