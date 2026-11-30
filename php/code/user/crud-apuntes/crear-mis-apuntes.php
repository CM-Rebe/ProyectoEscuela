<?php
define("ACCESS", true);
require_once __DIR__ . "/../../../includes/funciones.php";

$volver = "../../../../html/user/crud-apuntes/crear-mis-apuntes.php";
$ir_a   = "../../../../html/user/crud-apuntes/ver-mis-apuntes.php";

$titulo      = trim($_POST["titulo"] ?? "");
$descripcion = trim($_POST["descripcion"] ?? "");
$curso       = trim($_POST["curso"] ?? "");
$materias_id = filter_input(INPUT_POST, "materias_id", FILTER_VALIDATE_INT);
$usuario_id  = $_SESSION["usuarios_id"] ?? null;

comprobar_datos(
    $titulo === "" || $descripcion === "" || $curso === "" || !$materias_id || !$usuario_id,
    ["Error:", "Completá todos los campos", 2, $volver]
);

comprobar_datos(
    empty($_FILES["archivo"]) || $_FILES["archivo"]["error"] !== UPLOAD_ERR_OK,
    ["Error:", "Tenés que subir un archivo PDF", 2, $volver]
);

$ext = strtolower(pathinfo($_FILES["archivo"]["name"], PATHINFO_EXTENSION));
comprobar_datos($ext !== "pdf", ["Error:", "Solo se permiten archivos PDF", 2, $volver]);

$carpeta = __DIR__ . "/../../../../uploads/apuntes";
if (!is_dir($carpeta)) {
    mkdir($carpeta, 0775, true);
}

$nombre_archivo = uniqid("apunte_", true) . ".pdf";
$ruta_fisica    = $carpeta . "/" . $nombre_archivo;
$ruta_bd        = "uploads/apuntes/" . $nombre_archivo;

comprobar_datos(
    !move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_fisica),
    ["Error:", "No se pudo guardar el PDF", 1, $volver]
);

$stmt = ejecutar_consulta_sql(
    "INSERT INTO apuntes (titulo, descripcion, curso, archivo, materias_id, usuarios_id)
     VALUES (?, ?, ?, ?, ?, ?)",
    [$titulo, $descripcion, $curso, $ruta_bd, $materias_id, $usuario_id]
) ?? mensaje("Error:", "Error en la base de datos", 1, $volver);

comprobar_datos($stmt->rowCount() === 0, ["Error:", "No se pudo guardar el apunte", 1, $volver]);

mensaje("Éxito:", "Apunte creado", 3, $ir_a);