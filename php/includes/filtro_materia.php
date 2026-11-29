<?php 

require_once __DIR__ . "/funciones.php"; 
access();

$buscador_valor = $_POST["filtro_materia"] ?? "";

$buscador_consulta_sin_valor = $buscador_consulta_sin_valor ?? "";

$buscador_consulta_con_valor = $buscador_consulta_con_valor ?? "";

if (regex_cadena("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]{1,}",$buscador_valor)) {
    $buscador_valor = "";
}

if (empty($buscador_valor)) {
    $stmt = ejecutar_consulta_sql($buscador_consulta_sin_valor,[]);
}
else {
    $stmt = ejecutar_consulta_sql($buscador_consulta_con_valor,[$buscador_valor]);
}

