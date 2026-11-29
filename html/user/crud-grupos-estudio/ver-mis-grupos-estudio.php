<?php define("ACCESS",true);

require_once __DIR__ . "/../../../php/includes/funciones.php";

$comprobar_sesion_tipo = "guest";
$comprobar_sesion_ruta_base = "../../../";
require_once __DIR__ . "/../../../php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Mis Grupos";
$head_ruta_base = "../../../";
$head_rutas_de_archivos_css = ["assets/css/components/tarjetas.css", "assets/css/pages/mis-listados.css"];
require __DIR__ . "/../../../php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => false,"direccion" => "html/user/principal.php"],
    ["nombre" => "Perfil", "habilitada" => true, "direccion" => "html/user/perfil.php"],
    ["nombre" => "Apuntes", "habilitada" => true, "direccion" => "html/user/apuntes.php"],
    ["nombre" => "Grupos Estudio", "habilitada" => true, "direccion" => "html/user/grupos-estudio.php"],
    ["nombre" => "Ranking", "habilitada" => true, "direccion" => "html/user/ranking.php"],
    ["nombre" => "Mis apuntes", "habilitada" => true, "direccion" => "html/user/curd-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => false, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
    ["nombre" => "Crear grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"],
    ["nombre" => "Editar grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php"],
    ["nombre" => "Eliminar grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/eliminar-mis-grupos-estudio.php"],
];
$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = true;
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../../php/includes/header.php";

// DATOS DE LA BASE DE DATOS (SE CARGAN DESPUES)
$mis_grupos_lista = [];
?>

<main class="contenido">
    <!-- ENCABEZADO -->
    <section class="encabezado-pagina">
        <h2 class="titulo-pagina">Mis grupos de estudio</h2>
        <a class="boton" href="html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php">Crear grupo</a>
    </section>
    <p class="pagina-descripcion">Consulta y administra los grupos de estudio que has creado.</p>
    <p class="pagina-contador"><?= count($mis_grupos_lista) ?> grupos creados</p>

    <!-- LISTA DE TARJETAS -->
    <section class="tarjetas-lista tarjetas-lista-mis">
        <?php foreach ($mis_grupos_lista as $tarjeta_grupo) {
            $tarjeta_grupo_propio = true;
            require __DIR__ . "/../../../php/includes/tarjeta-grupo.php";
        } ?>
    </section>
    <?php if (empty($mis_grupos_lista)) { echo '<p class="listado-vacio">Todavía no creaste grupos de estudio.</p>'; } ?>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php";
require __DIR__ . "/../../../php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "";
$footer_ruta_enlace_crear_cuenta = "";
$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../../php/includes/footer.php";
?>