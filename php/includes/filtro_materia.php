<?php 

require_once __DIR__ . "/funciones.php"; 
access();

/** @var int $buscador_valor save the values to generate an a consulte to obtain others values after */
$filtro_materia_valor = $_POST["filtro_materia"] ?? "";

$filtro_materia_consulta_con_valor = $filtro_materia_consulta_con_valor ?? "";

if (regex_cadena("[0-9]{1,}",$filtro_materia_valor)) {
    $buscador_valor = "";
}

if (!empty($filtro_materia_valor)) {
    if (!empty($filtro_materia_consulta_con_valor)) {
        # code...
    }
    $stmt = ejecutar_consulta_sql($filtro_materia_consulta_con_valor,[$filtro_materia_valor]);
}
