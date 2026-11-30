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
    ["nombre" => "Mis apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
];

$header_mostrar_buscador = true;
$header_mostrar_filtro_materia = true;
$header_ruta_form_buscador_y_filtro_materia = "html/user/apuntes.php";
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../php/includes/header.php";

$stmt = ejecutar_consulta_sql("SELECT A.apuntes_id AS apuntes_id,A.titulo AS titulo,A.descripcion AS descripcion,A.curso AS curso,A.archivo AS archivo,A.voto_positivo 
AS voto_positivo,A.voto_negativo AS voto_negativo, NV.no_votar_id AS no_votar_id FROM apuntes A 
LEFT JOIN no_votar NV ON A.apuntes_id = NV.apuntes_id AND NV.usuarios_id = ?",[$_SESSION["usuarios_id"]]);

$buscador_consulta_con_valor = "SELECT A.apuntes_id AS apuntes_id,A.titulo AS titulo,A.descripcion AS descripcion,A.curso AS curso,A.archivo AS archivo,A.voto_positivo 
AS voto_positivo,A.voto_negativo AS voto_negativo, NV.no_votar_id AS no_votar_id FROM apuntes A 
LEFT JOIN no_votar NV ON A.apuntes_id = NV.apuntes_id AND NV.usuarios_id = ".$_SESSION["usuarios_id"]." WHERE titulo LIKE ?";
require __DIR__ . "/../../php/includes/buscador.php";

$filtro_materia_consulta_con_valor = "SELECT A.apuntes_id AS apuntes_id,A.titulo AS titulo,A.descripcion AS descripcion,A.curso AS curso,A.archivo AS archivo,A.voto_positivo 
AS voto_positivo,A.voto_negativo AS voto_negativo, NV.no_votar_id AS no_votar_id FROM apuntes A 
LEFT JOIN no_votar NV ON A.apuntes_id = NV.apuntes_id AND NV.usuarios_id = ".$_SESSION["usuarios_id"]." WHERE materias_id LIKE ?";
require __DIR__ . "/../../php/includes/filtro_materia.php";

if (isset($stmt)) {
    $stmt = $stmt->fetchAll() ?? [];
}
else {
    $stmt = [];
}
?>

<main class="contenido">
    <?php
        if (!empty($stmt)) {
            foreach ($stmt as $value) {
                if (isset($value["no_votar_id"])) {
                    echo '
                        <section>
                            <h2>'.e($value["titulo"]).'-'.e($value["curso"]).'</h2>
                            <p>'.e($value["descripcion"]).'</p>
                            <p>Votos P '.e($value["voto_positivo"]).' '.e($value["voto_negativo"]).'</p>
                            <a href="'.e($value["archivo"]).'" target="_blank" rel="noopener noreferrer">
                                Descargar PDF
                            </a>
                            <form action="php/code/votar/votar_p.php" method="post">
                                <input type="hidden" name="apuntes_id" value="'.e($value["apuntes_id"]).'">
                                <button type="submit" disabled>Votar positivo</button>
                            </form>
                            <form action="php/code/votar/votar_n.php" method="post">
                                <input type="hidden" name="apuntes_id" value="'.e($value["apuntes_id"]).'">
                                <button type="submit" disabled>Votar negativo</button>
                            </form>
                        </section>
                    ';
                }
                else {
                    echo '
                        <section>
                            <h2>'.e($value["titulo"]).'-'.e($value["curso"]).'</h2>
                            <p>'.e($value["descripcion"]).'</p>
                            <p>Votos P '.e($value["voto_positivo"]).' '.e($value["voto_negativo"]).'</p>
                            <a href="'.e($value["archivo"]).'" target="_blank" rel="noopener noreferrer">
                                Descargar PDF
                            </a>
                            <form action="php/code/votar/votar_p.php" method="post">
                                <input type="hidden" name="apuntes_id" value="'.e($value["apuntes_id"]).'">
                                <button type="submit">Votar positivo</button>
                            </form>
                            <form action="php/code/votar/votar_n.php" method="post">
                                <input type="hidden" name="apuntes_id" value="'.e($value["apuntes_id"]).'">
                                <button type="submit">Votar negativo</button>
                            </form>
                        </section>
                    ';
                }
            }
        }
        else {
            echo "no hay apuntes";
        }

    ?>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/apuntes.php";
require __DIR__ . "/../../php/includes/pop-up-error.php";

$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../php/includes/footer.php";
?>