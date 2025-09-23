<?php
include_once(__DIR__ . '/../../controller/autoCtrl.php');
include_once(__DIR__ . '/../../controller/personaCtrl.php');

$obj = new PersonaCtrl();
$arrayPersonas = $obj->mostrarTodasPersonas();
if (empty($arrayPersonas)) {

    echo '<h1 class="text-light">No se encuentran autos cargados</h1>';

} else {
    ?>

    <table class="table table-dark table-striped table-hover">
        <thead>
            <tr>
                <th scope="col">DNI</th>
                <th scope="col">Apellido</th>
                <th scope="col">Nombre</th>
                <th scope="col">Fecha Nacimiento</th>
                <th scope="col">Telefono</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php foreach ($arrayPersonas as $personas) { ?>
                    <th scope="row"><?php echo $personas->getNroDni(); ?></th>
                    <td><?php echo $personas->getApellido(); ?></td>
                    <td><?php echo $personas->getNombre(); ?></td>
                    <td><?php echo $personas->getFechaNac(); ?></td>
                    <td><?php echo $personas->getTelefono(); ?></td>
                </tr><?php } ?>
        </tbody>
    </table>

    <?php
} ?>