<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="../css/estilosHeader.css">
    <link rel="stylesheet" href="../css/estilosParaFooter.css">
    <link rel="stylesheet" href="../css/ejercicio6.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex flex-column justify-content-center align-items-center min-vh-100">

    <?php include_once '../Estructura/header.php'; ?>
    <div
        class="container flex-grow-1 m-3 bg-black w-75  gap-3 d-flex flex-column justify-content-center align-items-center rounded shadow-lg">

        <h1 class="text-light">Cargar persona</h1>

        <form action="accionNuevaPersona.php" method="POST"
            class="d-flex flex-column justify-content-center align-items-center rounded needs-validation" novalidate>
            <div class="mb-3 d-flex flex-wrap justify-content-center align-items-center gap-4">


                <div class="col-md-4">
                    <label for="dni" class="form-label text-light">Ingrese el dni</label>
                    <input type="number" class="form-control form-control-lg w-100" id="dni" name="dni" required
                        placeholder="Ej 46504200" min="0" max="99999999">
                    <div class="invalid-feedback">
                        Ingresá un DNI valido.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="apellido" class="form-label text-light">Ingrese el apellido</label>
                    <input type="text" class="form-control form-control-lg w-100" placeholder="Sanchez" id="apellido"
                        name="apellido" required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,}$">
                    <div class="invalid-feedback">
                        Ingresá un apellido valido.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="nombre" class="form-label text-light">Ingrese el nombre</label>
                    <input type="text" class="form-control form-control-lg w-100" placeholder="Joaquin" id="nombre"
                        name="nombre" required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,}$">
                    <div class="invalid-feedback">
                        Ingresá un nombre valido.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="fechaNac" class="form-label text-light">Ingrese la fecha de nacimiento</label>
                    <input type="date" class="form-control form-control-lg w-100" placeholder="Sanchez" id="fechaNac"
                        name="fechaNac" required max="<?= date('Y-m-d') ?>">
                    <div class="invalid-feedback">
                        Ingresá una fecha valid.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="telefono" class="form-label text-light">Ingrese el telefono</label>
                    <input type="tel" class="form-control form-control-lg w-100" placeholder="2984535322" id="telefono"
                        name="telefono" required pattern="^[0-9]{8,15}$">
                    <div class="invalid-feedback">
                        Ingresá un telefono valido.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="domicilio" class="form-label text-light">Ingrese el domicilio</label>
                    <input type="text" class="form-control form-control-lg w-100" id="telefono" name="domicilio"
                        required pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ0-9\s\-,\.]{5,100}$"
                        placeholder="Ej: San Martín 1234, piso 2">
                </div>


            </div>
            <button type="submit" class="btn btn-light mb-3">Enviar</button>
        </form>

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