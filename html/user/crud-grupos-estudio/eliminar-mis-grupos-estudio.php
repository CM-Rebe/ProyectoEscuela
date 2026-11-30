<?php define("ACCESS",true);

require_once __DIR__ . "/../../../php/includes/funciones.php";

$comprobar_sesion_tipo = "guest";
$comprobar_sesion_ruta_base = "../../../";
require_once __DIR__ . "/../../../php/code/log/comprobar-sesion.php";

$head_titulo_pagina = "Editar Grupos";
$head_ruta_base = "../../../";
$head_rutas_de_archivos_css = ["assets/css/pages/formulario-crud.css"];
require __DIR__ . "/../../../php/includes/head.php";

$header_rutas_menu_hamburguesa = [
    ["nombre" => "Inicio", "habilitada" => true,"direccion" => "html/user/principal.php"],
    ["nombre" => "Perfil", "habilitada" => true, "direccion" => "html/user/perfil.php"],
    ["nombre" => "Apuntes", "habilitada" => true, "direccion" => "html/user/apuntes.php"],
    ["nombre" => "Grupos Estudio", "habilitada" => true, "direccion" => "html/user/grupos-estudio.php"],
    ["nombre" => "Ranking", "habilitada" => true, "direccion" => "html/user/ranking.php"],
    ["nombre" => "Mis apuntes", "habilitada" => true, "direccion" => "html/user/crud-apuntes/ver-mis-apuntes.php"],
    ["nombre" => "Mis grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php"],
    ["nombre" => "Crear grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"],
    ["nombre" => "Editar grupos de estudio", "habilitada" => true, "direccion" =>"html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php"],
    ["nombre" => "Eliminar grupos de estudio", "habilitada" => false, "direccion" =>"html/user/crud-grupos-estudio/eliminar-mis-grupos-estudio.php"],
];
$header_mostrar_buscador = false;
$header_mostrar_filtro_materia = false;
$header_mostrar_icono_usuario = true;
require __DIR__ . "/../../../php/includes/header.php";

$grupo_estudios_id = $_POST["grupo_estudios_id"] ?? mensaje("Información:","No se ha seleccionado un grupo de estudio, por favor, seleccione una",4,"ver-mis-grupos-estudio.php");
?>

<main>
<?php 
$stmt = ejecutar_consulta_sql("SELECT materias_id,nombre FROM materias",[]);
$opciones = [];

if (!empty($stmt)) {
    foreach ($stmt->fetchAll() as $fila) {
        $opciones[] = [
            "materias_id" => $fila["materias_id"],
            "nombre" => $fila["nombre"],
        ];
    }
}

$form_ruta_accion = "php/code/user/crud-grupos-estudio/eliminar-mis-grupos-estudio.php";
$form_titulo = "¿Estás seguro de eliminar el grupo de estudio?";
$form_datos = [
    [
        "campo" => [
            "campo_tipo" => "input",
            "id" => "",
            "name" => "grupo_estudios_id",
            "type" => "hidden",
            "value" => $grupo_estudios_id,
            "required" => "required",
        ],
    ],
];
$form_nombre_boton_submit = "Editar Grupo de Estudio";
$form_boton_volver = ["nombre" => "Volver", "ruta" => "html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php",];
require_once __DIR__ . "/../../../php/includes/formulario.php";

?>
</main>

<?php
$pop_up_error_ruta_redirigir_mensaje = "html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php";
require __DIR__ . "/../../../php/includes/pop-up-error.php";

$footer_ruta_enlace_iniciar_sesion = "";
$footer_ruta_enlace_crear_cuenta = "";
$footer_ruta_enlace_cerrar_sesion = "php/code/log/cerrar-sesion.php";
require __DIR__ . "/../../../php/includes/footer.php";
?>