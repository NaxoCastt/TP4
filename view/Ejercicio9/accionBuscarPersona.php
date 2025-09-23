<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 9</title>
    <link rel="stylesheet" href="../css/estilosHeader.css">
    <link rel="stylesheet" href="../css/estilosParaFooter.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex flex-column justify-content-center align-items-center min-vh-100">

    <?php include_once '../Estructura/header.php';
    include_once(__DIR__ . '/../../controller/autoCtrl.php');
    include_once(__DIR__ . '/../../controller/personaCtrl.php');

    $obj = new PersonaCtrl();
    $envio = $obj->encontrarPersona();
    $dniNuevo = encapsuladorMetodos();


    ?>
    <div
        class="container flex-grow-1 m-3 bg-black w-75  gap-3 d-flex flex-column justify-content-center align-items-center rounded shadow-lg">
        <?php if ($envio == null) {


            echo '<h2 class="text-danger">La persona no está registrada</h2>';
            echo '<a href="../Ejercicio6/nuevaPersona.php" class="btn btn-light">Registrar</a>';
        } else {


            ?>
            <h1 class="text-light">Modificacion <?php echo $envio->getNroDni() ?></h1>

            <form action="actualizarDatosPersona.php" method="POST"
                class="d-flex flex-column justify-content-center align-items-center rounded needs-validation" novalidate>
                <div class="mb-3 d-flex flex-wrap justify-content-center align-items-center gap-4">

                    <input type="hidden" name="dni" value="<?php echo $envio->getNroDni() ?>">
                    <div class="col-md-4">
                        <label for="marca" class="form-label text-light">Marca</label>

                        <input type="text" class="form-control form-control-lg w-100" placeholder="Gavilán" id="apellido"
                            name="apellido" required minlength="2" maxlength="20" pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,}$"
                            value="<?php echo $envio->getApellido() ?>">
                        <div class="invalid-feedback">
                            Ingresá un apellido valido.
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="modelo" class="form-label text-light">Nombre</label>
                        <input type="text" class="form-control form-control-lg w-100" placeholder="2000" id="nombre"
                            name="nombre" required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,}$"
                            value="<?php echo $envio->getNombre() ?>">
                        <div class="invalid-feedback">
                            Ingresá un nombre valido.
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="fechaNac" class="form-label text-light">Fecha de nacimiento</label>
                        <input type="date" class="form-control form-control-lg w-100" placeholder="42849200" id="fechaNac"
                            name="fechaNac" required max="<?= date('Y-m-d') ?>" value="<?php echo $envio->getFechaNac() ?>">
                        <div class="invalid-feedback">
                            Ingresá una fecha valida.
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="telefono" class="form-label text-light">Telefono</label>
                        <input type="tel" class="form-control form-control-lg w-100" placeholder="2984535320" id="telefono"
                            name="telefono" required pattern="^[0-9]{8,15}$" value="<?php echo $envio->getTelefono() ?>">
                        <div class="invalid-feedback">
                            Ingresá un telefono valido.
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="domicilio" class="form-label text-light">Domicilio</label>
                        <input type="text" class="form-control form-control-lg w-100" id="domicilio" name="domicilio"
                            required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s\-,\.]{5,100}$"
                            placeholder="Ej: San Martín 1234, piso 2" value="<?php echo $envio->getDomicilio() ?>">
                    </div>
                    <div class="invalid-feedback">
                        Ingresá un domicilio valido.
                    </div>
                </div>

                <button type="submit" class="btn btn-light mb-3">modificar</button>
        </div>
        </form>
    <?php } ?>
    </div>



    <?php

    include_once '../Estructura/footer.php'; ?>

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