<?php
include_once(__DIR__ . '/../../controller/autoCtrl.php');
include_once(__DIR__ . '/../../controller/personaCtrl.php');

$obj = new AutoCtrl();
$arrayAutos = $obj->mostrarTodosAutos();
if (empty($arrayAutos)) {

    echo '<h1 class="text-light h-100">No se encuentran autos cargados</h1>';

} else {
    ?>

    <table class="table table-dark table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">Patente</th>
                <th scope="col">Marca</th>
                <th scope="col">Modelo</th>
                <th scope="col">Dni dueño</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php foreach ($arrayAutos as $auto) { ?>
                    <th scope="row"><?php echo $auto->getPatente(); ?></th>
                    <td><?php echo $auto->getMarca(); ?></td>
                    <td><?php echo $auto->getModelo(); ?></td>
                    <td><?php echo $auto->getDniDuenio(); ?></td>
                </tr><?php } ?>
        </tbody>
    </table>

    <?php
} ?>