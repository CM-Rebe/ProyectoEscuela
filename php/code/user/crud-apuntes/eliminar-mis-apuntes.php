<?php define("ACCESS", true);

require_once __DIR__ . "/../../../includes/funciones.php";

$volver = "../../../../html/user/crud-apuntes/ver-mis-apuntes.php";

$apuntes_id = filter_input(INPUT_POST, "apuntes_id", FILTER_VALIDATE_INT);
$usuario_id = $_SESSION["usuarios_id"] ?? null;

comprobar_datos(
    !$apuntes_id || !$usuario_id,
    ["Error:", "Apunte no válido", 2, $volver]
);

$stmt = ejecutar_consulta_sql(
    "SELECT archivo FROM apuntes WHERE apuntes_id = ? AND usuarios_id = ?",
    [$apuntes_id, $usuario_id]
) ?? mensaje("Error:", "Error en la base de datos", 1, $volver);

$apunte = $stmt->fetch();
comprobar_datos(!$apunte, ["Error:", "Apunte no encontrado o sin permiso", 2, $volver]);

ejecutar_consulta_sql("DELETE FROM no_votar WHERE apuntes_id = ?", [$apuntes_id]);

$del = ejecutar_consulta_sql(
    "DELETE FROM apuntes WHERE apuntes_id = ? AND usuarios_id = ?",
    [$apuntes_id, $usuario_id]
) ?? mensaje("Error:", "Error al eliminar el apunte", 1, $volver);

comprobar_datos($del->rowCount() === 0, ["Error:", "No se pudo eliminar el apunte", 1, $volver]);

if (!empty($apunte["archivo"])) {
    $ruta_fisica = __DIR__ . "/../../../../" . $apunte["archivo"];
    if (is_file($ruta_fisica)) {
        unlink($ruta_fisica);
    }
}

mensaje("Éxito:", "Apunte eliminado", 3, $volver);