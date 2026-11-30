<?php define("ACCESS",true);

require_once __DIR__ . "/../../php/includes/funciones.php";

$comprobar_sesion_tipo = "guest";
$comprobar_sesion_ruta_base = "../../";
require_once __DIR__ . "/../../php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Grupos De Estudio";
$head_ruta_base = "../../";
$head_rutas_de_archivos_css = ["assets/css/components/tarjetas.css"];
require __DIR__ . "/../../php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => true,"direccion" => "html/user/principal.php"],
    ["nombre" => "Perfil", "habilitada" => true, "direccion" => "html/user/perfil.php"],
    ["nombre" => "Apuntes", "habilitada" => true, "direccion" => "html/user/apuntes.php"],
    ["nombre" => "Grupos Estudio", "habilitada" => false, "direccion" => "html/user/grupos-estudio.php"],
    ["nombre" => "Ranking", "habilitada" => true, "direccion" => "html/user/ranking.php"],
    ["nombre" => "Mis apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
];

$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = true;
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../php/includes/header.php";

$stmt = ejecutar_consulta_sql("SELECT GE.grupo_estudios_id AS grupo_estudios_id, GE.usuarios_id AS usuarios_id,GE.nombre AS grupo_estudios_nombre,GE.tema_repasar AS tema_repasar,
GE.fecha AS fecha,GE.hora AS hora,GE.lugar AS lugar,GE.cantidad_maxima AS cantidad_maxima,M.nombre AS materias_nombre
FROM materias M LEFT JOIN grupo_estudios GE
ON M.materias_id = GE.materias_id",[]);

$buscador_consulta_con_valor = "SELECT GE.grupo_estudios_id AS grupo_estudios_id, GE.usuarios_id AS usuarios_id,GE.nombre AS grupo_estudios_nombre,GE.tema_repasar AS tema_repasar,
GE.fecha AS fecha,GE.hora AS hora,GE.lugar AS lugar,GE.cantidad_maxima AS cantidad_maxima,M.nombre AS materias_nombre
FROM materias M LEFT JOIN grupo_estudios GE
ON M.materias_id = GE.materias_id
WHERE GE.nombre = ?";
require __DIR__ . "/../../php/includes/buscador.php";

$filtro_materia_consulta_con_valor = "SELECT GE.grupo_estudios_id AS grupo_estudios_id, GE.usuarios_id AS usuarios_id,GE.nombre AS grupo_estudios_nombre,GE.tema_repasar AS tema_repasar,
GE.fecha AS fecha,GE.hora AS hora,GE.lugar AS lugar,GE.cantidad_maxima AS cantidad_maxima,M.nombre AS materias_nombre
FROM materias M LEFT JOIN grupo_estudios GE
ON M.materias_id = GE.materias_id
WHERE GE.materias_id = ?";
require __DIR__ . "/../../php/includes/buscador.php";

if (isset($stmt)) {
    $stmt = $stmt->fetchAll() ?? [];
}
else {
    $stmt = [];
}

?>

<main class="contenido">
    <h2 class="titulo-pagina">Grupos de estudio:</h2>

    <?php foreach ($stmt as $value) {
        if (isset($value["usuarios_id"]) && $value["usuarios_id"] === $_SESSION["usuarios_id"]) {
                    echo '
                        <section>
                            <h2>'.e($value["grupo_estudios_nombre"] ?? "").'</h2>
                            <p>TEMA A REPASAR: '.e($value["tema_repasar"] ?? "").'</p>
                            <p>Materia: '.e($value["materias_nombre"] ?? "").'</p>
                            <p>Fecha: '.e($value["fecha"] ?? "").'</p>
                            <p>Hora: '.e($value["hora"] ?? "").'</p>
                            <p>Lugar de reunión: '.e($value["lugar"] ?? "").'</p>
                            <p>Cantidad máxima integrantes: '.e($value["cantidad_maxima"] ?? "").'</p>
                            <form action="php/code/user/crud-grupos-estudio/unirse-a-grupo.php" method="post">
                                <input type="hidden" name="grupo_estudios_id" value="'.e($value["grupo_estudios_id"] ?? "").'">
                                <button type="submit" disabled>Unirse</button>
                            </form>
                            <form action="php/code/user/crud-grupos-estudio/salir-del-grupo.php" method="post">
                                <input type="hidden" name="grupo_estudios_id" value="'.e($value["grupo_estudios_id"] ?? "").'">
                                <button type="submit" disabled>Salir</button>
                            </form>
                        </section>
                    ';
                }
                else {
                    echo '
                        <section>
                            <h2>'.e($value["grupo_estudios_nombre"] ?? "").'</h2>
                            <p>TEMA A REPASAR: '.e($value["tema_repasar"] ?? "").'</p>
                            <p>Materia: '.e($value["materias_nombre"] ?? "").'</p>
                            <p>Fecha: '.e($value["fecha"] ?? "").'</p>
                            <p>Hora: '.e($value["hora"] ?? "").'</p>
                            <p>Lugar de reunión: '.e($value["lugar"] ?? "").'</p>
                            <p>Cantidad máxima integrantes: '.e($value["cantidad_maxima"] ?? "").'</p>
                            <form action="php/code/user/crud-grupos-estudio/unirse-a-grupo.php" method="post">
                                <input type="hidden" name="grupo_estudios_id" value="'.e($value["grupo_estudios_id"] ?? "").'">
                                <button type="submit">Unirse</button>
                            </form>
                            <form action="php/code/user/crud-grupos-estudio/salir-del-grupo.php" method="post">
                                <input type="hidden" name="grupo_estudios_id" value="'.e($value["grupo_estudios_id"] ?? "").'">
                                <button type="submit">Salir</button>
                            </form>
                        </section>
                    ';
                }
    } ?>
    <?php if (empty($stmt)) { echo '<p class="listado-vacio">Todavía no hay grupos de estudio para mostrar.</p>'; } ?>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/grupos-estudio.php";
require __DIR__ . "/../../php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "";
$footer_ruta_enlace_crear_cuenta = "";
$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../php/includes/footer.php";
?>