<?php define("ACCESS",true);

require_once __DIR__ . "/../../php/includes/funciones.php";

$comprobar_sesion_tipo = "guest";
$comprobar_sesion_ruta_base = "../../../";
require_once __DIR__ . "/../../php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Apuntes";
$head_ruta_base = "../../";
$head_rutas_de_archivos_css = ["assets/css/components/tarjetas.css"];
require __DIR__ . "/../../php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => true,"direccion" => "html/user/principal.php"],
    ["nombre" => "Perfil", "habilitada" => true, "direccion" => "html/user/perfil.php"],
    ["nombre" => "Apuntes", "habilitada" => false, "direccion" => "html/user/apuntes.php"],
    ["nombre" => "Grupos Estudio", "habilitada" => true, "direccion" => "html/user/grupos-estudio.php"],
    ["nombre" => "Ranking", "habilitada" => true, "direccion" => "html/user/ranking.php"],
    ["nombre" => "Mis apuntes", "habilitada" => true, "direccion" => "html/user/curd-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
];

$buscador_consulta_sin_valor = "SELECT * FROM apuntes";
$buscador_consulta_con_valor = "SELECT * FROM apuntes WHERE nombre LIKE ?";
require __DIR__ . "/../../php/includes/buscador.php";

$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = true;
$header_ruta_form_buscador_y_filtro_materia = "html/user/apuntes.php";
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../php/includes/header.php";
?>

<main class="contenido">

</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/apuntes.php";
require __DIR__ . "/../../php/includes/pop-up-error.php";

$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../php/includes/footer.php";
?>