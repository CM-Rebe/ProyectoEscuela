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
    ["nombre" => "Mis apuntes", "habilitada" => false, "direccion" => "html/user/crud-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Crear apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/crear-mis-apuntes.php"],
    ["nombre" => "Editar apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/editar-mis-apuntes.php"],
    ["nombre" => "Eliminar apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/eliminar-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
];
$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = true;
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../../php/includes/header.php";

$stmt = ejecutar_consulta_sql("SELECT A.apuntes_id AS apuntes_id,A.titulo AS titulo,A.descripcion AS descripcion,A.curso AS curso,A.archivo AS archivo,A.voto_positivo 
AS voto_positivo,A.voto_negativo AS voto_negativo FROM apuntes A WHERE A.usuarios_id = ?",[$_SESSION["usuarios_id"]]);

$buscador_consulta_con_valor = "SELECT A.apuntes_id AS apuntes_id,A.titulo AS titulo,A.descripcion AS descripcion,A.curso AS curso,A.archivo AS archivo,A.voto_positivo 
AS voto_positivo,A.voto_negativo AS voto_negativo, NV.no_votar_id AS no_votar_id FROM apuntes A 
LEFT JOIN no_votar NV ON A.apuntes_id = NV.apuntes_id WHERE titulo LIKE ? AND A.usuarios_id = ".$_SESSION["usuarios_id"];
require __DIR__ . "/../../../php/includes/buscador.php";

$filtro_materia_consulta_con_valor = "SELECT A.apuntes_id AS apuntes_id,A.titulo AS titulo,A.descripcion AS descripcion,A.curso AS curso,A.archivo AS archivo,A.voto_positivo 
AS voto_positivo,A.voto_negativo AS voto_negativo, NV.no_votar_id AS no_votar_id FROM apuntes A 
LEFT JOIN no_votar NV ON A.apuntes_id = NV.apuntes_id WHERE materias_id LIKE ? AND A.usuarios_id = ".$_SESSION["usuarios_id"];
require __DIR__ . "/../../../php/includes/filtro_materia.php";

if (isset($stmt)) {
    $stmt = $stmt->fetchAll() ?? [];
}
else {
    $stmt = [];
}
?>

<main class="contenido">
    <!-- ENCABEZADO -->
    <section class="encabezado-pagina">
        <h2 class="titulo-pagina">Mis apuntes</h2>
        <a class="boton" href="html/user/crud-apuntes/crear-mis-apuntes.php">Crear apunte</a>
    </section>
    <p class="pagina-descripcion">Consulta y administra los apuntes que has compartido.</p>
    <p class="pagina-contador"><?= count($stmt) ?> apuntes publicados</p>

    <!-- LISTA DE TARJETAS -->
    <section class="tarjetas-lista tarjetas-lista-mis">
        <?php foreach ($stmt as $value) {
            echo '
                <section>
                    <h2>'.e($value["titulo"]).'-'.e($value["curso"]).'</h2>
                    <p>'.e($value["descripcion"]).'</p>
                    <p>VOTOS POSITIVOS '.e($value["voto_positivo"]).'</p>
                    <p>VOTOS NEGATIVOS '.e($value["voto_negativo"]).'</p>
                    <a href="'.e($value["archivo"]).'" target="_blank" rel="noopener noreferrer">
                        Descargar PDF
                    </a>
                    <form action="html/user/crud-apuntes/editar-mis-apuntes.php" method="post">
                        <input type="hidden" name="apuntes_id" value="'.e($value["apuntes_id"]).'">
                        <button type="submit">Editar</button>
                    </form>
                    <form action="html/user/crud-apuntes/eliminar-mis-apuntes.php" method="post">
                        <input type="hidden" name="apuntes_id" value="'.e($value["apuntes_id"]).'">
                        <button type="submit">Eliminar</button>
                    </form>
                </section>
            ';
        } ?>
    </section>
    <?php if (empty($stmt)) { echo '<p class="listado-vacio">Todavía no publicaste apuntes.</p>'; } ?>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/crud-apuntes/ver-mis-apuntes.php";
require __DIR__ . "/../../../php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "";
$footer_ruta_enlace_crear_cuenta = "";
$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../../php/includes/footer.php";
?>