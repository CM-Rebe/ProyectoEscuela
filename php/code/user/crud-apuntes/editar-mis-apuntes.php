<?php define("ACCESS", true);

require_once __DIR__ . "/../../../includes/funciones.php";

$volver = "../../../../html/user/crud-apuntes/ver-mis-apuntes.php";

$apuntes_id  = filter_input(INPUT_POST, "apuntes_id", FILTER_VALIDATE_INT);
$titulo      = trim($_POST["titulo"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$curso       = trim($_POST["curso"] ?? "");
$materias_id = filter_input(INPUT_POST, "materias_id", FILTER_VALIDATE_INT);
$usuario_id  = $_SESSION["usuarios_id"] ?? null;

comprobar_datos(
    !$apuntes_id || !$usuario_id,
    ["Error:", "Apunte no válido", 2, $volver]
);

$stmt = ejecutar_consulta_sql(
    "SELECT titulo, descripcion, curso, archivo, materias_id FROM apuntes WHERE apuntes_id = ? AND usuarios_id = ?",
    [$apuntes_id, $usuario_id]
) ?? mensaje("Error:", "Error en la base de datos", 1, $volver);

$apunte = $stmt->fetch();
comprobar_datos(!$apunte, ["Error:", "Apunte no encontrado o sin permiso", 2, $volver]);

$campos_sql = [];
$params_sql = [];

if ($titulo !== "") {
    $campos_sql[] = "titulo = ?";
    $params_sql[] = $titulo;
}

if ($descripcion !== "") {
    $campos_sql[] = "descripcion = ?";
    $params_sql[] = $descripcion;
}

if ($curso !== "") {
    $campos_sql[] = "curso = ?";
    $params_sql[] = $curso;
}

if ($materias_id) {
    $campos_sql[] = "materias_id = ?";
    $params_sql[] = $materias_id;
}

// PDF nuevo (opcional)
if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] !== UPLOAD_ERR_NO_FILE) {
    comprobar_datos($_FILES["archivo"]["error"] !== UPLOAD_ERR_OK, ["Error:", "Falló la subida del archivo", 1, $volver]);

    $ext = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));
    comprobar_datos($ext !== "pdf", ["Error:", "Solo se permiten archivos PDF", 2, $volver]);

    $carpeta = __DIR__ . "/../../../../uploads/apuntes";
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0775, true);
    }

    $nombre_nuevo = uniqid("apunte_", true) . ".pdf";
    $ruta_fisica_nueva = $carpeta . "/" . $nombre_nuevo;

    comprobar_datos(
        !move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_fisica_nueva),
        ["Error:", "No se pudo guardar el nuevo PDF", 1, $volver]
    );

    if (!empty($apunte["archivo"])) {
        $ruta_vieja = __DIR__ . "/../../../../" . $apunte["archivo"];
        if (is_file($ruta_vieja)) {
            unlink($ruta_vieja);
        }
    }

    $campos_sql[] = "archivo = ?";
    $params_sql[] = "uploads/apuntes/" . $nombre_nuevo;
}

comprobar_datos(
    empty($campos_sql),
    ["Información:", "No modificaste ningún campo", 4, $volver]
);

$sql = "UPDATE apuntes SET " . implode(", ", $campos_sql) . " WHERE apuntes_id = ? AND usuarios_id = ?";
$params_sql[] = $apuntes_id;
$params_sql[] = $usuario_id;

$upd = ejecutar_consulta_sql($sql, $params_sql)
    ?? mensaje("Error:", "Error al actualizar el apunte", 1, $volver);

mensaje("Éxito:", "Apunte actualizado", 3, $volver);