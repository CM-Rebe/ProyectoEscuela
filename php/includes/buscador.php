<?php 

require_once __DIR__ . "/funciones.php"; 
access();

/** @var int $buscador_valor save the values to generate an a consulte to obtain others values after */
$buscador_valor = $_POST["buscador"] ?? "";

$buscador_consulta_sin_valor = $buscador_consulta_sin_valor ?? "";

$buscador_consulta_con_valor = $buscador_consulta_con_valor ?? "";

if (regex_cadena("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,}",$buscador_valor)) {
    $buscador_valor = "";
}

if (empty($buscador_valor)) {
    if (!empty($buscador_consulta_sin_valor)) {
        $stmt = ejecutar_consulta_sql($buscador_consulta_sin_valor,[]);
    }
}
else {
    if (!empty($buscador_consulta_con_valor)) {
        $stmt = ejecutar_consulta_sql($buscador_consulta_con_valor,[$buscador_valor]);
    }
}