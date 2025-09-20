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

<body class="d-flex flex-column justify-content-center align-items-center min-vh-100">

    <?php include_once '../Estructura/header.php'; ?>
    <div
        class="container bg-black w-75 h-75 p-3 gap-3 d-flex flex-column justify-content-center align-items-center rounded shadow-lg">

        <h1 class="text-light">Ver todos las personas registradas</h1>
        <?php include_once 'listaPersonasTabla.php';
        ?>

        <a href="autosPersona.php" class="btn btn-light">Buscar por DNI</a>
    </div>



    <?php include_once '../Estructura/footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>