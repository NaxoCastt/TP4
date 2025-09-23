<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
    <link rel="stylesheet" href="../css/estilosHeader.css">
    <link rel="stylesheet" href="../css/estilosParaFooter.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex flex-column justify-content-center align-items-center min-vh-100">


    <?php include_once '../Estructura/header.php';
    include_once(__DIR__ . '/../../controller/autoCtrl.php');
    include_once(__DIR__ . '/../../controller/personaCtrl.php');

    $obj = new AutoCtrl();

    $resultado = $obj->buscarAuto(); ?>
    <div
        class="container m-3 bg-black w-75 p-3 gap-3 d-flex flex-column justify-content-center align-items-center rounded shadow-lg">

        <h1 class="text-light">Buscar auto</h1>

        <?php
        if ($resultado == null) {

            echo '<h1 class="text-light">Auto no encontrado</h1>';


        } else {

            echo '<h1 class="text-light">Patente: ' . $resultado->getPatente() . '</h1>';
            echo '<h3 class="text-light">Marca: ' . $resultado->getMarca() . '</h3>';
            echo '<h3 class="text-light">Modelo: ' . $resultado->getModelo() . '</h3>';
            echo '<h3 class="text-light">Nro DNI del dueño: ' . $resultado->getDniDuenio() . '</h3>';
        } ?>

        <a href="buscarAuto.php" class="btn btn-light">Volver</a>

    </div>



    <?php include_once '../Estructura/footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>