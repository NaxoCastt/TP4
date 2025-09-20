<?php
include_once '../../controller/Ejercicio5/Ejercicio5.php';
$obj = new Ejercicio5();
$arrayAutos = $obj->AutosDePersona();
if (empty($arrayAutos)) {

    echo '<h1 class="text-light">No se encuentran autos cargados para esta persona</h1>';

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