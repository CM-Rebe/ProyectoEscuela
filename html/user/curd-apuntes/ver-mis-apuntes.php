<?php define("ACCESS",true);

require_once __DIR__ . "/../../../php/includes/funciones.php";

$comprobar_sesion_tipo = "guest";
$comprobar_sesion_ruta_base = "../../../";
require_once __DIR__ . "/../../../php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Mis Apuntes";
$head_ruta_base = "../../../";
$head_rutas_de_archivos_css = ["assets/css/components/tarjetas.css", "assets/css/pages/mis-listados.css"];
require __DIR__ . "/../../../php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => true,"direccion" => "html/user/principal.php"],
    ["nombre" => "Perfil", "habilitada" => true, "direccion" => "html/user/perfil.php"],
    ["nombre" => "Apuntes", "habilitada" => true, "direccion" => "html/user/apuntes.php"],
    ["nombre" => "Grupos Estudio", "habilitada" => true, "direccion" => "html/user/grupos-estudio.php"],
    ["nombre" => "Ranking", "habilitada" => true, "direccion" => "html/user/ranking.php"],
    ["nombre" => "Mis apuntes", "habilitada" => false, "direccion" => "html/user/curd-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Crear apuntes", "habilitada" => true, "direccion" => "html/user/curd-apuntes/crear-mis-apuntes.php"],
    ["nombre" => "Editar apuntes", "habilitada" => true, "direccion" => "html/user/curd-apuntes/editar-mis-apuntes.php"],
    ["nombre" => "Eliminar apuntes", "habilitada" => true, "direccion" => "html/user/curd-apuntes/eliminar-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
];
$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = true;
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../../php/includes/header.php";

// DATOS DE LA BASE DE DATOS (SE CARGAN DESPUES)
$mis_apuntes_lista = [];
?>

<main class="contenido">
    <!-- ENCABEZADO -->
    <section class="encabezado-pagina">
        <h2 class="titulo-pagina">Mis apuntes</h2>
        <a class="boton" href="html/user/curd-apuntes/crear-mis-apuntes.php">Crear apunte</a>
    </section>
    <p class="pagina-descripcion">Consulta y administra los apuntes que has compartido.</p>
    <p class="pagina-contador"><?= count($mis_apuntes_lista) ?> apuntes publicados</p>

    <!-- LISTA DE TARJETAS -->
    <section class="tarjetas-lista tarjetas-lista-mis">
        <?php foreach ($mis_apuntes_lista as $tarjeta_apunte) {
            $tarjeta_apunte_propio = true;
            require __DIR__ . "/../../../php/includes/tarjeta-apunte.php";
        } ?>
    </section>
    <?php if (empty($mis_apuntes_lista)) { echo '<p class="listado-vacio">Todavía no publicaste apuntes.</p>'; } ?>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/curd-apuntes/ver-mis-apuntes.php";
require __DIR__ . "/../../../php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "";
$footer_ruta_enlace_crear_cuenta = "";
$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../../php/includes/footer.php";
?>