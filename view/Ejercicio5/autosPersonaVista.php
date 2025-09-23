<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
    <link rel="stylesheet" href="../css/estilosHeader.css">
    <link rel="stylesheet" href="../css/estilosParaFooter.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex flex-column min-vh-100 justify-content-center align-items-center">


    <?php include_once '../Estructura/header.php';
    include_once(__DIR__ . '/../../controller/autoCtrl.php');
    include_once(__DIR__ . '/../../controller/personaCtrl.php');

    $obj = new PersonaCtrl();

    $resultado = $obj->buscarPersona(); ?>

    <div
        class="container bg-black w-75 mb-3 p-3 gap-3 d-flex flex-column justify-content-center align-items-center rounded shadow-lg">

        <h1 class="text-light">Buscar persona</h1>
        <div class="gap-3 d-flex flex-row justify-content-center align-items-center">
            <div class="gap-3 d-flex flex-column justify-content-center align-items-center">
                <?php
                if ($resultado == null) {

                    echo '<h1 class="text-light">Persona no encontrada</h1>';


                } else {

                    echo '<h1 class="text-light">DNI: ' . $resultado->getNroDni() . '</h1>';
                    echo '<h3 class="text-light">Apellido: ' . $resultado->getApellido() . '</h3>';
                    echo '<h3 class="text-light">Nombre: ' . $resultado->getNombre() . '</h3>';
                    echo '<h3 class="text-light">Fecha de nacimiento: ' . $resultado->getFechaNac() . '</h3>';
                    echo '<h3 class="text-light">telefono: ' . $resultado->getTelefono() . '</h3>';
                    ?>
                </div>
                <div class=""></div>
                <div class="gap-3 d-flex flex-column justify-content-center align-items-center">
                    <h1 class="text-light">Autos en posesion</h1>

                    <?php include_once 'autosBusquedaTabla.php';
                } ?>
            </div>
        </div>

        <a href="autosPersona.php" class="btn btn-light bt-lg">Volver</a>
    </div>



    <?php include_once '../Estructura/footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>