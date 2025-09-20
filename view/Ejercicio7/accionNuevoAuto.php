<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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

    <?php include_once '../Estructura/header.php'; ?>
    <div
        class="container flex-grow-1 m-3 bg-black w-75  gap-3 d-flex flex-column justify-content-center align-items-center rounded shadow-lg">

        <h1 class="text-light">Cargar auto</h1>

        <?php
        include_once '../../controller/Ejercicio7/Ejercicio7.php';
        $carga = new Ejercicio7;
        $resultado = $carga->agregarAutito();
        if ($resultado == 0) {

            echo '<h2 class="text-success">Auto cargado con exito</h2>';
            echo '<a href="nuevoAuto.php" class="btn btn-light">Volver</a>';
            
        } else if ($resultado == 1) {
            
            echo '<h2 class="text-danger">El auto ya fue registrado</h2>';
            echo '<a href="nuevoAuto.php" class="btn btn-light">Volver</a>';
        } else if ($resultado == 2) {
            
            echo '<h2 class="text-danger">No se puede cargar el auto debido a que la persona no fue registrada</h2>';
            echo '<a href="../Ejercicio6/nuevaPersona.php" class="btn btn-light">Registrarse</a>';
            
        } else if ($resultado == 3) {
            
            echo '<h2 class="text-danger">La persona no pudo ser cargada debido a un error en el servidor</h2>';
            echo '<a href="nuevoAuto.php" class="btn btn-light">Volver</a>';

        }

        ?>


        

    </div>



    <?php include_once '../Estructura/footer.php'; ?>

    <script>(() => {
            'use strict'

            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            const forms = document.querySelectorAll('.needs-validation')

            // Loop over them and prevent submission
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>