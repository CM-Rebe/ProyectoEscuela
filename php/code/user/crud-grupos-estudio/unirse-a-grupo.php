<?php define("ACCESS",true);

require_once __DIR__ . "/../../../includes/funciones.php";

$grupo_estudios_id = $_POST["grupo_estudios_id"] ?? mensaje("Informacion:","Grupo de estudio no seleccionado",4,"../../../../html/user/grupos-estudio.php");

comprobar_datos(empty($grupo_estudios_id),["Informacion:","Grupo de estudio no seleccionado",4,"../../../../html/user/grupos-estudio.php"]);

$stmt = ejecutar_consulta_sql("SELECT usuarios_id FROM usuarios_en_grupos
WHERE grupo_estudios_id = ? AND usuarios_id = ?", [$grupo_estudios_id,$_SESSION["usuarios_id"]]) 
?? mensaje("Error:","Error en la base de datos",1,"../../../../html/user/grupos-estudio.php");

comprobar_datos($stmt->rowCount() > 0,["Informacion:","Ya estás en este grupo",4,"../../../../html/user/grupos-estudio.php"]);

$stmt = ejecutar_consulta_sql("SELECT COUNT(*) AS usuarios FROM usuarios_en_grupos
WHERE grupo_estudios_id = ?", [$grupo_estudios_id]) 
?? mensaje("Error:","Error en la base de datos",1,"../../../../html/user/grupos-estudio.php");

$usuarios_en_el_grupo = [];

if (!empty($stmt)) {
    $usuarios_en_el_grupo = $stmt->fetch();
}

$stmt = ejecutar_consulta_sql("SELECT cantidad_maxima FROM grupo_estudios
WHERE grupo_estudios_id = ?", [$grupo_estudios_id]) 
?? mensaje("Error:","Error en la base de datos",1,"../../../../html/user/grupos-estudio.php");

$cantidad_maxima = [];

if (!empty($stmt)) {
    $cantidad_maxima = $stmt->fetch();
}

if (!empty($usuarios_en_el_grupo) && isset($usuarios_en_el_grupo["usuarios"]) && $usuarios_en_el_grupo["usuarios"] < ($cantidad_maxima["cantidad_maxima"] ?? 10)) {
    $stmt = ejecutar_consulta_sql("INSERT INTO usuarios_en_grupos
    (usuarios_id,grupo_estudios_id) VALUES
    (?,?)", [$_SESSION["usuarios_id"],$grupo_estudios_id]) 
    ?? mensaje("Error:","Error en la base de datos",1,"../../../../html/user/grupos-estudio.php");

    comprobar_datos($stmt->rowCount() === 0,["Error:","Hubo un error al unirse al grupo",1,"../../../../html/user/grupos-estudio.php"]);

    mensaje("Éxito:","Has entrado al grupo",3,"../../../../html/user/grupos-estudio.php");
}
else {
    mensaje("Información:","El grupo tiene el máximo de integrantes",4,"../../../../html/user/grupos-estudio.php");
}