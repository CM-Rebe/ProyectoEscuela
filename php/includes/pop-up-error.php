<?php require_once __DIR__ . "/funciones.php"; access();

/** @var string $pop_up_error_ruta_redirigir_mensaje URL that redirect an a page if the user click in the button "Entendido"*/
$pop_up_error_ruta_redirigir_mensaje = $pop_up_error_ruta_redirigir_mensaje ?? "../../index.php";

/** @var array $mensaje array that contain the information of message error*/
$mensaje = [
    "titulo" => $_SESSION["mensaje"]["titulo"] ?? null,
    "texto" => $_SESSION["mensaje"]["texto"] ?? null,
    "tipo" => $_SESSION["mensaje"]["tipo"] ?? null,
];
$_SESSION["mensaje"] = [];

if (isset($mensaje["titulo"]) && isset($mensaje["texto"])
    && isset($mensaje["tipo"])) { 
    switch ($mensaje["tipo"]) {
        case 1:
            $pop_up_clase = "pop-up-rojo";
        break;
        case 2:
            $pop_up_clase = "pop-up-amarillo";
        break;
        case 3:
            $pop_up_clase = "pop-up-verde";
        break;
        case 4:
            $pop_up_clase = "pop-up-azul";
        break;
        default:
            $pop_up_clase = "pop-up-azul";
        break;
    }
    echo '<div class="pop-up contenedor-c">
            <article class="pop-up-caja '.$pop_up_clase.' contenedor-v">
                <h3>'.e($mensaje["titulo"]).'</h3>
                <p>'.e($mensaje["texto"]).'</p>
                <a class="boton" href="'.e($pop_up_error_ruta_redirigir_mensaje).'">Entiendo</a>
            </article>
        </div>';
}

?>