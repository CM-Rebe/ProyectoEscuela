<?php define("ACCESS",true);

require_once __DIR__ . "/php/includes/funciones.php";

$comprobar_sesion_tipo = "persona-admin";
$comprobar_sesion_ruta_base = "";
require_once __DIR__ . "/php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Bienvenido";
$head_ruta_base = "";
$head_rutas_de_archivos_css = [
    "assets/css/components/tarjetas.css",
    "assets/css/pages/inicio.css",
];
require __DIR__ . "/php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => false,"direccion" => ""],
    ["nombre" => "Crea una Cuenta", "habilitada" => true,"direccion" => "html/logging/crear-cuenta.php", "separador" => true],
    ["nombre" => "Inicia Sesión", "habilitada" => true,"direccion" => "html/logging/iniciar-sesion.php"],
];
$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = false;
$header_mostrar_icono_usuario = false;
require __DIR__ . "/php/includes/header.php";

// DATOS DE LA BASE DE DATOS (SE CARGAN DESPUES)
$inicio_apuntes = [];
$inicio_grupos = [];
?>

<main class="contenido">

    <!-- PORTADA -->
    <section class="portada">
        <p class="portada-etiqueta">Bienvenida a Apuntes Técnicos</p>
        <h2>Todo lo que necesitas para estudiar, en un solo lugar.</h2>
        <p>Explora apuntes por materia, encuentra grupos de estudio y aprende junto a otros estudiantes.</p>
        <div class="portada-botones">
            <a class="boton" href="html/user/principal.php">Explorar apuntes</a>
            <a class="boton-secundario" href="html/user/grupos-estudio.php">Ver grupos de estudio</a>
        </div>
        <p class="portada-nota">Puedes explorar sin cuenta; inicia sesión para compartir, votar o unirte a un grupo.</p>
    </section>

    <!-- VISTA PREVIA -->
    <h2 class="vista-titulo">Una vista de lo que encontrarás</h2>
    <section class="vista-tarjetas">

        <?php foreach ($inicio_apuntes as $apunte) { ?>
        <article class="tarjeta">
            <p class="tarjeta-etiqueta">Apuntes</p>
            <h3><?= e($apunte["titulo"] ?? "") ?></h3>
            <p class="tarjeta-subtitulo"><?= e($apunte["materia"] ?? "") ?> · <?= e($apunte["anio"] ?? "") ?>.° año</p>
            <p><?= e($apunte["descripcion"] ?? "") ?></p>
            <p><?= e($apunte["archivo"] ?? "") ?> · <?= e($apunte["voto_positivo"] ?? 0) ?> votos positivos</p>
            <a class="boton-secundario" href="html/user/apuntes.php">Ver apunte</a>
        </article>
        <?php } ?>

        <?php foreach ($inicio_grupos as $grupo) { ?>
        <article class="tarjeta">
            <p class="tarjeta-etiqueta">Grupos de estudio</p>
            <h3><?= e($grupo["tema_repasar"] ?? "") ?></h3>
            <p class="tarjeta-subtitulo"><?= e($grupo["materia"] ?? "") ?> · máx. <?= e($grupo["cantidad_maxima"] ?? "") ?> integrantes</p>
            <?php if (!empty($grupo["fecha"])) { ?>
                <p><?= e(date("d/m/Y", strtotime($grupo["fecha"]))) ?> · <?= e(substr($grupo["hora"] ?? "", 0, 5)) ?> h</p>
            <?php } ?>
            <p><?= e($grupo["lugar"] ?? "") ?></p>
            <a class="boton-secundario" href="html/user/grupos-estudio.php">Ver grupo</a>
        </article>
        <?php } ?>

        <?php if (empty($inicio_apuntes) && empty($inicio_grupos)) { ?>
            <p>Todavía no hay apuntes ni grupos publicados.</p>
        <?php } ?>

    </section>

    <!-- INVITACION A PARTICIPAR -->
    <section class="participar">
        <h3>¿Quieres participar?</h3>
        <p>Crea tu cuenta para publicar apuntes, votar y sumarte a grupos de estudio.</p>
    </section>

</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "index.php";
require __DIR__ . "/php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "html/logging/iniciar-sesion.php";
$footer_ruta_enlace_crear_cuenta = "html/logging/crear-cuenta.php";
$footer_ruta_enlace_cerrar_sesion = "html/logging/cerrar-sesion.php";
require __DIR__ . "/php/includes/footer.php";
?>