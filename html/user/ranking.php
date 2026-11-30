<?php define("ACCESS",true);

require_once __DIR__ . "/../../php/includes/funciones.php";

$comprobar_sesion_tipo = "guest";
$comprobar_sesion_ruta_base = "../../";
require_once __DIR__ . "/../../php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Ranking";
$head_ruta_base = "../../";
$head_rutas_de_archivos_css = [
    "assets/css/components/tarjetas.css",
    "assets/css/pages/ranking.css",
];
require __DIR__ . "/../../php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => true,"direccion" => "html/user/principal.php"],
    ["nombre" => "Perfil", "habilitada" => true, "direccion" => ""],
    ["nombre" => "Apuntes", "habilitada" => true, "direccion" => "html/user/apuntes.php"],
    ["nombre" => "Grupos Estudio", "habilitada" => true, "direccion" => "html/user/grupos-estudio.php"],
    ["nombre" => "Ranking", "habilitada" => false, "direccion" => "html/user/ranking.php"],
    ["nombre" => "Mis apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
];
$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = false;
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../php/includes/header.php";

$stmt = ejecutar_consulta_sql("SELECT U.nombre AS nombre, U.apellido AS apellido, U.curso AS curso,
COUNT(A.apuntes_id) AS apuntes,
SUM(A.voto_positivo - A.voto_negativo) AS votos,
(COUNT(A.apuntes_id) * 10) + SUM(A.voto_positivo - A.voto_negativo) AS total
FROM apuntes A
LEFT JOIN usuarios U ON U.usuarios_id = A.usuarios_id
GROUP BY U.usuarios_id
ORDER BY total DESC LIMIT 5", []);

$buscador_consulta_con_valor = "SELECT U.nombre AS nombre, U.apellido AS apellido, U.curso AS curso,
COUNT(A.apuntes_id) AS apuntes,
SUM(A.voto_positivo - A.voto_negativo) AS votos,
(COUNT(A.apuntes_id) * 10) + SUM(A.voto_positivo - A.voto_negativo) AS total
FROM apuntes A
LEFT JOIN usuarios U ON U.usuarios_id = A.usuarios_id
WHERE U.nombre LIKE ?
GROUP BY U.usuarios_id
ORDER BY total DESC LIMIT 5";
require __DIR__ . "/../../php/includes/buscador.php";

if (isset($stmt)) {
    $stmt = $stmt->fetchAll() ?? [];
}
else {
    $stmt = [];
}

?>

<main class="contenido">
    <h2 class="titulo-pagina">RANKING COLABORADORES (LOS APUNTES VALEN X10):</h2>

    <section class="tarjetas-lista">
        <?php foreach ($stmt as $i => $colaborador) { ?>
        <article class="tarjeta">
            <p class="tarjeta-etiqueta"><?= $i + 1 ?>.</p>
            <h3 class="ranking-nombre"><?= e($colaborador["nombre"] ?? "") ?></h3>
            <div class="tarjeta-fila">
                <p class="tarjeta-subtitulo">APUNTES: <?= e($colaborador["apuntes"] ?? 0) ?></p>
                <p class="tarjeta-subtitulo">VOTOS TOTALES: <?= e($colaborador["votos"] ?? 0) ?></p>
                <p class="tarjeta-subtitulo">DIAMONDS: <?= e($colaborador["total"] ?? 0) ?></p>
            </div>
        </article>
        <?php } ?>
    </section>
    <?php if (empty($stmt)) { echo '<p class="listado-vacio">Todavía no hay colaboradores en el ranking.</p>'; } ?>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/ranking.php";
require __DIR__ . "/../../php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "";
$footer_ruta_enlace_crear_cuenta = "";
$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../php/includes/footer.php";
?>