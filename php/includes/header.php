<?php require_once __DIR__ . "/funciones.php"; access();

/** @var array $header_rutas_menu_hamburguesa URLS that show in the hamburguer menu */
$header_rutas_menu_hamburguesa = $header_rutas_menu_hamburguesa ?? [];

/** @var bool $header_mostrar_buscador Show the search in the header */
$header_mostrar_buscador = $header_mostrar_buscador ?? false;

/** @var bool $header_ruta_form_buscador Define the route from send user search to search an a value */
$header_ruta_form_buscador_y_filtro_materia = $header_ruta_form_buscador_y_filtro_materia ?? "";

/** @var bool $header_mostrar_filtro_materia Shows the subject filter in the header */
$header_mostrar_filtro_materia = $header_mostrar_filtro_materia ?? false;

/** @var bool $header_mostrar_icono_usuario Shows user icon in the header */
$header_mostrar_icono_usuario = $header_mostrar_icono_usuario ?? false;

?>

<header class="contenedor-h">
    <section class="contenedor-h">
        <?php if (!empty($header_rutas_menu_hamburguesa)) {
            echo ' 
            <button class="contenedor-v">
                <span></span>
                <span></span>
                <span></span>
            </button> ';
        } ?>
        <img src="assets/static/img/Logo AT.png" alt="Logo Apuntes Técnicos">
        <h1>Apuntes Técnicos</h1>
    </section>
    <?php if ($header_mostrar_icono_usuario) { 
        echo '<img src="assets/static/img/silueta-de-usuarios.png" alt="Logo usuario">'; 
    } ?>
</header>
<aside class="contenedor-v">
    <?php foreach ($header_rutas_menu_hamburguesa as $rutas) {
        if (isset($rutas["habilitada"]) && $rutas["habilitada"]) {
          echo '<a href="'.$rutas["direccion"].'">'.$rutas["nombre"].'</a>';  
        }
        else {
            echo '<p>'.$rutas["nombre"].'</p>';
        }
    }?>
</aside>
<nav>
    <?php if ($header_mostrar_buscador) {
        echo '
            <form action="'.e($header_ruta_form_buscador_y_filtro_materia).'" method="POST">
                <input type="text" name="buscador" required>
            </form>
        ';
    } ?>
    <?php if ($header_mostrar_filtro_materia) {
        $stmt = ejecutar_consulta_sql("SELECT materias_id,nombre FROM materias",[]);
        $opciones = [];
        if (isset($stmt)) { $opciones = $stmt->fetchAll(); }
        echo '<form action="'.e($header_ruta_form_buscador_y_filtro_materia).'" method="POST">';
            crear_campo_formulario([],[
                "campo_tipo" => "select",
                "id" => "materias_id",
                "name" => "materias_id",
                "required" => "required",
                "opciones" => $opciones ?? [],
            ],);
        echo '</form>';
    } ?>
</nav>

