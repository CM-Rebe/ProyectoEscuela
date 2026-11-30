<?php define("ACCESS",true);

require_once __DIR__ . "/../../../includes/funciones.php";

$grupo_estudios_id = $_POST["grupo_estudios_id"] ?? mensaje("Información","Grupo de estudio no seleccionado, seleccione uno",4,"../../../../html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php");
$materias_id = $_POST["materias_id"] ?? null;
$nombre = $_POST["nombre"] ?? null;
$tema_repasar = $_POST["tema_repasar"] ?? null;
$fecha = $_POST["fecha"] ?? null; 
$hora = $_POST["hora"] ?? null;
$lugar = $_POST["lugar"] ?? null;
$cantidad_maxima = $_POST["cantidad_maxima"] ?? null;

function actualizar_columna(string $columna,mixed $dato,int $grupo_estudios_id) : int {
    if (!empty($dato)) {
        $stmt = ejecutar_consulta_sql("UPDATE grupo_estudios
        SET ".$columna." = ? WHERE grupo_estudios_id = ?", [$dato,$grupo_estudios_id]) 
        ?? mensaje("Error:","Error en la base de datos",1,"../../../../html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php");
        if ($stmt->rowCount() > 0) {return 1;}
        return 0;
    }
    return 0;
}
$hubo_actualizacion = 0;
$hubo_actualizacion += actualizar_columna("materias_id",$materias_id,$grupo_estudios_id);
$hubo_actualizacion += actualizar_columna("nombre",$nombre,$grupo_estudios_id);
$hubo_actualizacion += actualizar_columna("tema_repasar",$tema_repasar,$grupo_estudios_id);
$hubo_actualizacion += actualizar_columna("fecha",$fecha,$grupo_estudios_id);
$hubo_actualizacion += actualizar_columna("hora",$hora,$grupo_estudios_id);
$hubo_actualizacion += actualizar_columna("lugar",$lugar,$grupo_estudios_id);
$hubo_actualizacion += actualizar_columna("cantidad_maxima",$cantidad_maxima,$grupo_estudios_id);

comprobar_datos($hubo_actualizacion === 0,["Información:","No se actualizó el grupo debido a datos iguales o ningunos",4,"../../../../html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php"]);

mensaje("Éxito:","Grupo actualizado",3,"../../../../html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php");