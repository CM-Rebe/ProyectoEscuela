<?php require_once __DIR__ . "/funciones.php"; access();

/** @var array $tarjeta_grupo fila de la base: grupo_id, titulo, tema_repasar, materia, fecha, hora, lugar, creador, integrantes, cantidad_maxima */
$tarjeta_grupo = $tarjeta_grupo ?? [];

/** @var bool $tarjeta_grupo_propio true muestra Editar y Borrar, false muestra el creador y el boton Unirse */
$tarjeta_grupo_propio = $tarjeta_grupo_propio ?? false;

$tarjeta_grupo_id = (int) ($tarjeta_grupo["grupo_id"] ?? 0);

// FECHA Y HORA CON FORMATO LEGIBLE
$tarjeta_grupo_fecha = !empty($tarjeta_grupo["fecha"]) ? date("d/m/Y", strtotime($tarjeta_grupo["fecha"])) : "";
$tarjeta_grupo_hora = substr($tarjeta_grupo["hora"] ?? "", 0, 5);

?>

<article class="tarjeta">
    <h3><?= e($tarjeta_grupo["titulo"] ?? "") ?></h3>
    <p class="tarjeta-subtitulo">TEMA: <?= e($tarjeta_grupo["tema_repasar"] ?? "") ?></p>
    <p class="tarjeta-subtitulo">MATERIA: <?= e($tarjeta_grupo["materia"] ?? "") ?></p>
    <div class="tarjeta-fila">
        <p class="tarjeta-subtitulo">FECHA: <?= e($tarjeta_grupo_fecha) ?></p>
        <p class="tarjeta-subtitulo">HORA: <?= e($tarjeta_grupo_hora) ?></p>
        <p class="tarjeta-subtitulo">LUGAR: <?= e($tarjeta_grupo["lugar"] ?? "") ?></p>
    </div>
    <?php if (!$tarjeta_grupo_propio) { ?>
        <p class="tarjeta-subtitulo">CREADOR: <?= e($tarjeta_grupo["creador"] ?? "") ?></p>
    <?php } ?>
    <p class="tarjeta-subtitulo">INTEGRANTES: <?= e($tarjeta_grupo["integrantes"] ?? 0) ?>/<?= e($tarjeta_grupo["cantidad_maxima"] ?? 0) ?></p>
    <div class="tarjeta-botones">
        <?php if ($tarjeta_grupo_propio) { ?>
            <a class="boton-secundario" href="html/user/crud-grupos-estudio/editar-mis-grupos-estudio.php?id=<?= $tarjeta_grupo_id ?>">Editar</a>
            <a class="boton-secundario" href="html/user/crud-grupos-estudio/eliminar-mis-grupos-estudio.php?id=<?= $tarjeta_grupo_id ?>">Borrar</a>
        <?php } else { ?>
            <button type="button" class="boton-secundario">UNIRSE</button>
        <?php } ?>
    </div>
</article>