<?php define("ACCESS",true);

require_once __DIR__ . "/../../../includes/funciones.php";

$materias_id = $_POST["materias_id"] ?? mensaje("Error:","Falta completar la materia del grupo",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");
$nombre = $_POST["nombre"] ?? mensaje("Error:","Falta completar el nombre del grupo",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");
$tema_repasar = $_POST["tema_repasar"] ?? mensaje("Error:","Falta completar la fecha del grupo",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");
$fecha = $_POST["fecha"] ?? mensaje("Error:","Falta completar el tema a repasar del grupo",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");
$hora = $_POST["hora"] ?? mensaje("Error:","Falta completar la hora del grupo",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");
$lugar = $_POST["lugar"] ?? mensaje("Error:","Falta completar el lugar del grupo",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");
$cantidad_maxima = $_POST["cantidad_maxima"] ?? mensaje("Error:","Falta completar la cantidad_maxima del grupo",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");

comprobar_datos(empty($materias_id) || regex_cadena("[0-9]{1,}",$materias_id),["Error:","Los datos la materia no cumplen con el formato solicitado",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"]);
comprobar_datos(empty($nombre) || regex_cadena("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{4,50}",$nombre),["Error:","Los datos del nombre no cumplen con el formato solicitado",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"]);
comprobar_datos(empty($tema_repasar) || regex_cadena("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ]{4,50}",$tema_repasar),["Error:","Los datos del tema a repasar no cumplen con el formato solicitado",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"]);
comprobar_datos(empty($fecha),["Error:","Los datos de la fecha no cumplen con el formato solicitado",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"]);
comprobar_datos(empty($hora),["Error:","Los datos de la hora no cumplen con el formato solicitado",2,"../../../../html/admin/crud-materias/crear-materias.php"]);
comprobar_datos(empty($lugar) || regex_cadena("[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ_-]{4,50}",$lugar),["Error:","Los datos del lugar no cumplen con el formato solicitado",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"]);
comprobar_datos(empty($cantidad_maxima) || !($cantidad_maxima > 1 && $cantidad_maxima < 11),["Error:","Los datos de la cantidad máxima no cumplen con el formato solicitado",2,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"]);

$stmt = ejecutar_consulta_sql("INSERT INTO grupo_estudios
(usuarios_id,materias_id,nombre,tema_repasar,fecha,hora,lugar,cantidad_maxima) VALUES
(?,?,?,?,?,?,?,?)", [$_SESSION["usuarios_id"],$materias_id,$nombre,$tema_repasar,$fecha,$hora,$lugar,$cantidad_maxima]) 
?? mensaje("Error:","Error en la base de datos",1,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php");

comprobar_datos($stmt->rowCount() === 0,["Error:","Hubo un error al crear el grupo",1,"../../../../html/user/crud-grupos-estudio/crear-mis-grupos-estudio.php"]);

mensaje("Éxito:","Grupo creado",3,"../../../../html/user/crud-grupos-estudio/ver-mis-grupos-estudio.php");