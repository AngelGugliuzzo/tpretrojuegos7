<?php
/*2. Detalle de Producto Individual (Particular) 🔍
Este código obtiene un solo producto por su ID y muestra sus datos, incluyendo la categoría relacionada.*/ 

/*💡 Resumen y Claves para Entender los Objetos
El concepto más importante es la delegación de responsabilidades:

Producto sabe de sus propias propiedades (titulo, consola, etc.) y tiene el ID de su categoría (categoria_id).

Producto NO sabe cómo buscar el nombre de la categoría. Delega esa tarea.

El método getNombreCategoria() o getCategoria() dentro de Producto le dice: "Oye, Categorias, yo tengo el ID $this->categoria_id, ¿me puedes dar el nombre que le corresponde?"

Categorias sabe exactamente cómo buscar su nombre por ID.

Esta forma de programar es más clara y mantenible porque si cambias la estructura de la tabla categorias, solo tienes que modificar la clase Categorias, y la clase Producto seguirá funcionando siempre que mantengas la clave foránea. ¡Estás en el camino correcto con la Programación Orientada a Objetos!

*/



// ASUMIMOS QUE EN ESTE ARCHIVO YA SE INCLUYERON LAS CLASES NECESARIAS
// Por ejemplo:
 require_once "class/Conexion.php";
 require_once "class/Categorias.php"; 
 require_once "class/Producto.php"; 

// 1. Obtener el ID del producto
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1; //le doy un valos prededeterminado de uno al get id

// 2. Inicializar la clase Producto y obtener el OBJETO Producto
$miProducto = new Producto();

$retroJuego = $miProducto->producto_x_id($id);
?>

<div class="row">
    <?php if ($retroJuego) { ?>
        <h1 class="text-center my-5"><?= $retroJuego->getTitulo() ?></h1>

        <div class="col">
            <div class="card mb-3">
                <div class="row g-0">
                    <div class="col-md-4">
                        <img src="<?= $retroJuego->getPortada() ?>" class="img-fluid rounded-start" alt="<?= $retroJuego->getTitulo() ?>">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">

                            <h5 class="card-title fs-2 text-primary"><?= $retroJuego->getTitulo() ?></h5>
                            <p class="card-text"><?= $retroJuego->getBajada() ?></p>
                            <p class="card-text"> <span class="fw-bold">Consola:</span> <?= $retroJuego->getConsola() ?> </p>
                            
                            <p class="card-text"><span class="fw-bold">Categoría:</span> <?= $retroJuego->getNombreCategoria() ?></p>
                            
                            <p class="card-text">#<?= $retroJuego->getTitulo() ?></p>
                        </div>

                        <h2 class="text-center">Puntuación:</h2>    

                        <div class="d-flex justify-content-center">

                            <div style="width:50px;height: 50px;" class="col-3 bg-success rounded-circle d-flex justify-content-center align-items-center">
                                <p class="fs-4 fw-bold p-5 text-white"><?= $retroJuego->getPuntuacion() ?></p>
                            </div>

                        </div>

                        <div class="card-body">
                            <a href="index.php?sec=contacto" class="btn btn-danger w-100 fw-bold">Consultar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php } else { ?>
        <h2 class="text-center m-5 text-danger">No se encontró el retrojuego deseado</h2>
    <?php } ?>


</div>