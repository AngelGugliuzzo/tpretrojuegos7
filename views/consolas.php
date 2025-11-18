<?php

$nombre_consola = isset($_GET['sec']) ? $_GET['sec'] : FALSE;
$miObjetoConsola = new consola();//-->sin la lase no puedo llamar al metodo
$consola = $miObjetoConsola->get_X_consola($nombre_consola);

//<img src="img/covers/<?=  $comic->getPortada() 

//revisar bien por que no encuentra la clase

?>

<h1 class="text-center">Consolas</h1>

<div class="row">
   <?php foreach($consola as $conso){  ?>

    <div class="col-4">
        <div class="card mb-4" style="width: 22rem;">
            <img height="400px" src="<?= $conso->getImagen() ?>" class="card-img-top" alt="">
<!--"img/consolas/-->
            <div class="card-body">
                <p class="fs-6 fw-bold text-danger"></p>
                <h5 class="card-title"></h5>
                <p class="card-text"></p>
            </div>
         
            <p class="text-primary"> <b><?= $conso->getMarca() ?> : <?= $conso->getDescripcion() ?></b></p>
            <!-- <p class="text-primary"> <b><?= $conso->getDescripcion() ?></b></p>-->
        </div>
    </div>
    <?php } ?>

</div>

   