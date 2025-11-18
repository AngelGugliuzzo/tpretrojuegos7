<?php

 require_once "class/Conexion.php";
 require_once "class/Categorias.php"; 
 require_once "class/Producto.php"; 

// 1. Inicializar la clase Producto para poder usar sus métodos
$miProducto = new Producto();
//$miCategoria= new Categorias();

// 2. Determinar si se filtrará por categoría (el profesor usó 'ser', lo mantenemos)
$categoria_id = isset($_GET['ser']) ? (int)$_GET['ser'] : null;

//echo('br');
//var_dump($categoria_id);
//echo('br');

// 3. Obtener el listado de productos como un ARRAY DE OBJETOS Producto
$juegos = $miProducto->catalogo_x_categoria($categoria_id);

// 4. Determinar el título de la página
$tituloJuego = "Catálogo Completo";
if ($categoria_id !== null) {
    // Para obtener el nombre de la categoría, usamos la clase Categorias
    $miCategoria = new Categorias();
    $objetoCategoria = $miCategoria->get_x_id($categoria_id);
    
    if ($objetoCategoria) {
        $tituloJuego = "Juegos de " . ucwords($objetoCategoria->getNombre());
    } else {
        // Si el ID de categoría no existe
        $tituloJuego = "Categoría No Encontrada";
    }
}
?>

<h1 class="text-center my-5"><?= $tituloJuego ?></h1>

<div class="row">
    <?php if (count($juegos)) { ?>
        <?php 
        /** @var Producto $retroJuego */
        foreach ($juegos as $retroJuego) { 
        ?>
            <div class="col-3">
                <div class="card mb-3">
                    <img height="400px" src="<?= $retroJuego->getPortada() ?>" class="card-img-top" alt="<?= $retroJuego->getNombreCategoria() ?>">
                    <div class="card-body">
                        
                        <h5 class="card-title fs-3"><?= ucwords($retroJuego->getTitulo()) ?></h5>
                        <p><span class="fw-bold text-success fs-6">Lanzamiento:</span> <?= $retroJuego->getPublicacion() ?></p>
                        
                        <p><span class="fw-bold">Categoría:</span> <?= $retroJuego->getNombreCategoria() ?></p>
                    </div>
                
                    <div class="card-body">
                        <a href="index.php?sec=particular&id=<?= $retroJuego->getId() ?>" class="btn btn-danger w-100 fw-bold">Ver más</a>
                    </div>
                </div>
            </div>
        <?php } ?>

    <?php } else { ?>
        <div class="col-12">
            <h2 class="text-center text-danger mb-5"> No se encontraron retrojuegos en esta categoría.</h2>
        </div>
    <?php } ?>
</div>