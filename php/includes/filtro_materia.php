<?php 

require_once __DIR__ . "/funciones.php"; 
access();

/** @var int $buscador_valor save the values to generate an a consulte to obtain others values after */
$buscador_valor = $_POST["filtro_materia"] ?? "";

$buscador_consulta_sin_valor = $buscador_consulta_sin_valor ?? "";

$buscador_consulta_con_valor = $buscador_consulta_con_valor ?? "";

if (regex_cadena("[0-9]{1,}",$buscador_valor)) {
    $buscador_valor = "";
}

if (empty($buscador_valor)) {
    $stmt = ejecutar_consulta_sql($buscador_consulta_sin_valor,[]);
}
else {
    $stmt = ejecutar_consulta_sql($buscador_consulta_con_valor,[$buscador_valor]);
}

