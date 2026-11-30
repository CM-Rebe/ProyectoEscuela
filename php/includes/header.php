<?php require_once __DIR__ . "/funciones.php"; access();

/** @var array $header_rutas_menu_hamburguesa URLS that show in the hamburguer menu. Optional key "separador" => true draws a line before that item */
$header_rutas_menu_hamburguesa = $header_rutas_menu_hamburguesa ?? [];

/** @var bool $header_mostrar_buscador Show the search in the header */
$header_mostrar_buscador = $header_mostrar_buscador ?? false;

/** @var bool $header_ruta_form_buscador Define the route from send user search to search an a value */
$header_ruta_form_buscador_y_filtro_materia = $header_ruta_form_buscador_y_filtro_materia ?? "";

/** @var bool $header_mostrar_filtro_materia Shows the subject filter in the header */
$header_mostrar_filtro_materia = $header_mostrar_filtro_materia ?? false;

/** @var bool $header_mostrar_icono_usuario Shows the logo (yellow circle) in the header */
$header_mostrar_icono_usuario = $header_mostrar_icono_usuario ?? false;

?>

<?php if (!empty($header_rutas_menu_hamburguesa)) {
    echo '<input type="checkbox" id="menu-activo" class="menu-casilla">';
} ?>

<header class="contenedor-h">
    <section class="encabezado-titulo contenedor-h">
        <?php if (!empty($header_rutas_menu_hamburguesa)) {
            echo ' 
            <label for="menu-activo" class="boton-menu" aria-label="Abrir menú">
                <span></span>
                <span></span>
                <span></span>
            </label> ';
        } ?>
        <h1>Apuntes Técnicos</h1>
    </section>
    <?php if ($header_mostrar_buscador) {
        echo '
            <form class="buscador" action="'.e($header_ruta_form_buscador_y_filtro_materia).'" method="POST">
                <input type="text" name="buscador" placeholder="Materia, material y apuntes">
                <button type="submit">Buscar</button>
            </form>
        ';
    } ?>
    <?php if ($header_mostrar_icono_usuario) { 
        echo '<img class="logo-encabezado" src="assets/static/img/Logo AT.png" alt="Logo Apuntes Técnicos">'; 
    } ?>
</header>

<?php if (!empty($header_rutas_menu_hamburguesa)) { ?>
<aside class="menu-lateral contenedor-v">
    <div class="menu-cabecera">
        <p>MENÚ</p>
        <label for="menu-activo" class="menu-cerrar" aria-label="Cerrar menú">&times;</label>
    </div>
    <?php foreach ($header_rutas_menu_hamburguesa as $rutas) {
        if (!empty($rutas["separador"])) {
            echo '<hr class="menu-separador">';
        }
        if (isset($rutas["habilitada"]) && $rutas["habilitada"]) {
          echo '<a href="'.$rutas["direccion"].'">'.$rutas["nombre"].'</a>';  
        }
        else {
            echo '<p class="menu-actual">'.$rutas["nombre"].'</p>';
        }
    }?>
</aside>
<?php } ?>
<nav>
    <?php if ($header_mostrar_filtro_materia) {
        $stmt = ejecutar_consulta_sql("SELECT materias_id,nombre FROM materias",[]);
        $opciones = [];
        if (isset($stmt)) { $opciones = $stmt->fetchAll(); }
        echo '<form action="'.e($header_ruta_form_buscador_y_filtro_materia).'" method="POST">';
            crear_campo_formulario([],[
                "campo_tipo" => "select",
                "id" => "materias_id",
                "name" => "materias_id",
                "opciones" => $opciones ?? [],
            ],);
            
        echo '<button type="submit">Buscar</button>
        </form>';
    } ?>
</nav>

