<?php define("ACCESS",true);

require_once __DIR__ . "/../../php/includes/funciones.php";

$comprobar_sesion_tipo = "guest";
$comprobar_sesion_ruta_base = "../../";
require_once __DIR__ . "/../../php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Mi Perfil";
$head_ruta_base = "../../";
$head_rutas_de_archivos_css = ["assets/css/pages/perfil.css"];
require __DIR__ . "/../../php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => true,"direccion" => "html/user/principal.php"],
    ["nombre" => "Perfil", "habilitada" => false, "direccion" => "html/user/perfil.php"],
    ["nombre" => "Apuntes", "habilitada" => true, "direccion" => "html/user/apuntes.php"],
    ["nombre" => "Grupos Estudio", "habilitada" => true, "direccion" => "html/user/grupos-estudio.php"],
    ["nombre" => "Ranking", "habilitada" => true, "direccion" => "html/user/ranking.php"],
    ["nombre" => "Mis apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
];
$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = false;
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../php/includes/header.php";

$stmt = ejecutar_consulta_sql("SELECT nombre,
apellido,curso FROM usuarios
WHERE usuarios_id = ?",[$_SESSION["usuarios_id"]]);

if (isset($stmt)) {
    $usuario = $stmt->fetch() ?? mensaje("Error:","Hubo un error al obtener el perfil del usuario",2,"principal.php");
}
else {
    $usuario = [];
}
?>

<main class="contenido">

    <!-- DATOS DEL USUARIO -->
    <section class="perfil-caja">
        <h2>Tu perfil:</h2>
        <p class="perfil-dato">NOMBRE: <span><?= e($usuario["nombre"] ?? "") ?></span></p>
        <p class="perfil-dato">APELLIDO: <span><?= e($usuario["apellido"] ?? "") ?></span></p>
        <p class="perfil-dato">CURSO: <span><?= e($usuario["curso"] ?? "") ?></span></p>
    </section>

    <section class="perfil-columnas">

        <!-- APUNTES DEL USUARIO -->
        <article class="perfil-caja">
            <h2>Tus apuntes:</h2>
            <?php 
                $stmt = ejecutar_consulta_sql("SELECT A.titulo AS titulo, M.nombre AS materia
                FROM apuntes A INNER JOIN materias M
                ON M.materias_id = A.materias_id
                WHERE usuarios_id = ?",[$_SESSION["usuarios_id"]]);
                if (isset($stmt)) {
                        $stmt = $stmt->fetchAll() ?? [];
                    }
                    else {
                        $stmt = [];
                    }
                foreach ($stmt as $apunte) : ?>
                    <div class="perfil-item">
                        <p class="perfil-item-titulo"><?= e($apunte["titulo"] ?? "") ?></p>
                        <p class="perfil-dato">MATERIA: <span><?= e($apunte["materia"] ?? "") ?></span></p>
                    </div>
            <?php endforeach; ?>
            <?php if (empty($stmt)) { echo '<p class="listado-vacio">Todavía no publicaste apuntes.</p>'; } ?>
        </article>

        <!-- GRUPOS DEL USUARIO -->
        <article class="perfil-caja">
            <h2>Tus grupos de estudio:</h2>
            <?php 
                $stmt = ejecutar_consulta_sql("SELECT GE.nombre AS nombre, M.nombre AS materia
                FROM grupo_estudios GE INNER JOIN materias M
                ON M.materias_id = GE.materias_id
                WHERE GE.usuarios_id = ?",[$_SESSION["usuarios_id"]]);
                if (isset($stmt)) {
                    $stmt = $stmt->fetchAll() ?? [];
                }
                else {
                    $stmt = [];
                }
                foreach ($stmt as $grupo) :
            ?>
                <div class="perfil-item">
                    <p class="perfil-item-titulo"><?= e($grupo["nombre"] ?? "") ?></p>
                    <p class="perfil-dato">MATERIA: <span><?= e($grupo["materia"] ?? "") ?></span></p>
                </div>
            <?php endforeach; ?>
            <?php if (empty($stmt)) { echo '<p class="listado-vacio">Todavía no creaste grupos de estudio.</p>'; } ?>
        </article>

    </section>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/perfil.php";
require __DIR__ . "/../../php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "";
$footer_ruta_enlace_crear_cuenta = "";
$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../php/includes/footer.php";
?>