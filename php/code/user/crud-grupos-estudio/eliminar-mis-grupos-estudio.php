<?php define("ACCESS",true);

require_once __DIR__ . "/../../../includes/funciones.php";

$grupo_estudios_id = $_POST["grupo_estudios_id"] ?? mensaje("Información","Grupo de estudio no seleccionado, seleccione uno",4,"../../../../html/user/crud-grupos-estudio/eliminar-mis-grupos-estudio.php");

$stmt = ejecutar_consulta_sql("DELETE FROM grupo_estudios
WHERE grupo_estudios_id = ?", [$grupo_estudios_id]) 
?? mensaje("Error:","Error en la base de datos",1,"../../../../html/user/crud-grupos-estudio/eliminar-mis-grupos-estudio.php");

comprobar_datos($stmt->rowCount() === 0,["Error:","No se pudo eliminar el grupo",1,"../../../../html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php"]);

mensaje("Éxito:","Grupo eliminado",3,"../../../../html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php");