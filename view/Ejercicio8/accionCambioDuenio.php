<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8</title>
    <link rel="stylesheet" href="../css/estilosHeader.css">
    <link rel="stylesheet" href="../css/estilosParaFooter.css">
    <link rel="stylesheet" href="../css/ejercicio6.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex flex-column justify-content-center align-items-center min-vh-100">

    <?php include_once '../Estructura/header.php';
    include_once(__DIR__ . '/../../controller/autoCtrl.php');
    include_once(__DIR__ . '/../../controller/personaCtrl.php');

    $obj = new AutoCtrl();
    $envio = $obj->buscarAuto();
    $dniNuevo = encapsuladorMetodos();


    ?>
    <div
        class="container flex-grow-1 m-3 bg-black w-75  gap-3 d-flex flex-column justify-content-center align-items-center rounded shadow-lg">
        <?php if ($envio == null) {


            echo '<h2 class="text-danger">El auto no fue encontrado</h2>';
            echo '<a href="cambioDuenio.php" class="btn btn-light">Volver</a>';
        } else {


            ?>
            <h1 class="text-light">Modificacion <?php echo $envio->getPatente() ?></h1>

            <form action="accionCambioDuenioVista.php" method="POST"
                class="d-flex flex-column justify-content-center align-items-center rounded needs-validation" novalidate>
                <div class="mb-3 d-flex flex-wrap justify-content-center align-items-center gap-4">

                    <input type="hidden" name="patente" value="<?php echo $envio->getPatente() ?>">
                    <div class="col-md-4">
                        <label for="marca" class="form-label text-light">Marca</label>

                        <input type="text" class="form-control form-control-lg w-100" placeholder="Ford" id="marca"
                            name="marca" required minlength="2" maxlength="20" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]+"
                            value="<?php echo $envio->getMarca() ?>">
                        <div class="invalid-feedback">
                            Ingresá una marca valida.
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="modelo" class="form-label text-light">Modelo</label>
                        <input type="number" class="form-control form-control-lg w-100" placeholder="2000" id="modelo"
                            name="modelo" required min="0" max="9999" value="<?php echo $envio->getModelo() ?>">
                        <div class="invalid-feedback">
                            Ingresá un modelo valido.
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="dni" class="form-label text-light">Dni del dueño anterior</label>
                        <input type="number" class="form-control form-control-lg w-100" placeholder="42849200" id="dni"
                            name="dni" required min="0" max="99999999" value="<?php echo $envio->getDniDuenio() ?>">
                        <div class="invalid-feedback">
                            Ingresá un DNI valido.
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="dni" class="form-label text-light">Dni del nuevo dueño</label>
                        <input type="number" class="form-control form-control-lg w-100" placeholder="42849200" id="dniNuevo"
                            name="dniNuevo" required min="0" max="99999999" value="<?php echo $dniNuevo['dni'] ?>">
                        <div class="invalid-feedback">
                            Ingresá un DNI valido.
                        </div>
                    </div>

                </div>
                <button type="submit" class="btn btn-light mb-3">Buscar</button>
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