<?php require_once __DIR__ . "/funciones.php"; access();

/** @var array $tarjeta_apunte fila de la base: material_id, titulo, materia, anio, descripcion, archivo, creador, voto_positivo, voto_negativo */
$tarjeta_apunte = $tarjeta_apunte ?? [];

/** @var bool $tarjeta_apunte_propio true muestra Editar y Borrar, false muestra el creador y los botones de votar */
$tarjeta_apunte_propio = $tarjeta_apunte_propio ?? false;

$tarjeta_apunte_id = (int) ($tarjeta_apunte["material_id"] ?? 0);

?>

<article class="tarjeta">
    <h3><?= e($tarjeta_apunte["titulo"] ?? "") ?></h3>
    <p class="tarjeta-subtitulo">CURSO: <?= e($tarjeta_apunte["anio"] ?? "") ?>.° año</p>
    <p class="tarjeta-subtitulo">MATERIA: <?= e($tarjeta_apunte["materia"] ?? "") ?></p>
    <p><?= e($tarjeta_apunte["descripcion"] ?? "") ?></p>

    <?php if ($tarjeta_apunte_propio) { ?>
        <p><?= e($tarjeta_apunte["archivo"] ?? "") ?></p>
        <p class="tarjeta-votos"><?= e($tarjeta_apunte["voto_positivo"] ?? 0) ?> positivos · <?= e($tarjeta_apunte["voto_negativo"] ?? 0) ?> negativos</p>
        <div class="tarjeta-botones">
            <a class="boton-secundario" href="<?= e($tarjeta_apunte["archivo"] ?? "") ?>" target="_blank">Ver archivo</a>
            <a class="boton-secundario" href="html/user/curd-apuntes/editar-mis-apuntes.php?id=<?= $tarjeta_apunte_id ?>">Editar</a>
            <a class="boton-secundario" href="html/user/curd-apuntes/eliminar-mis-apuntes.php?id=<?= $tarjeta_apunte_id ?>">Borrar</a>
        </div>
    <?php } else { ?>
        <div class="tarjeta-botones">
            <a class="boton-secundario" href="<?= e($tarjeta_apunte["archivo"] ?? "") ?>" target="_blank">Descargar archivo</a>
        </div>
        <p class="tarjeta-subtitulo">CREADOR: <?= e($tarjeta_apunte["creador"] ?? "") ?></p>
        <div class="tarjeta-votos-fila">
            <div class="tarjeta-voto">
                <p>Votos positivos: <?= e($tarjeta_apunte["voto_positivo"] ?? 0) ?></p>
                <button type="button" class="boton-secundario">POSITIVO</button>
            </div>
            <div class="tarjeta-voto">
                <p>Votos negativos: <?= e($tarjeta_apunte["voto_negativo"] ?? 0) ?></p>
                <button type="button" class="boton-secundario">NEGATIVO</button>
            </div>
        </div>
    <?php } ?>
</article>