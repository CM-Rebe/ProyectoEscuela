<?php define("ACCESS",true);

require_once __DIR__ . "/../../includes/funciones.php"; 

$apuntes_id = $_POST["apuntes_id"] ?? "";

$stmt = ejecutar_consulta_sql("SELECT usuarios_id,apuntes_id FROM no_votar WHERE usuarios_id = ? AND apuntes_id = ?",[$_SESSION["usuarios_id"],$apuntes_id]);

comprobar_datos($stmt->rowCount() > 0,["Info:","No puedes votar otra vez",4,"../../../html/user/apuntes.php"]);

$stmt = ejecutar_consulta_sql("INSERT INTO no_votar (usuarios_id,apuntes_id) VALUES (?,?)",[$_SESSION["usuarios_id"],$apuntes_id]);

$stmt = ejecutar_consulta_sql("SELECT voto_positivo FROM apuntes WHERE apuntes_id = ?",[$apuntes_id]);

comprobar_datos(!isset($stmt),["Error:","No existe stmt",2,"../../../html/user/apuntes.php"]);

$stmt = $stmt->fetch();

$stmt = ejecutar_consulta_sql("UPDATE apuntes SET voto_positivo = ? WHERE apuntes_id = ?",[$stmt["voto_positivo"]+1,$apuntes_id]);

header("Location: ../../../html/user/apuntes.php");
exit;