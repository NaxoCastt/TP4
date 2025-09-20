<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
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

        <h1 class="text-light">Cargar auto</h1>

        <form action="accionNuevoAuto.php" method="POST"
            class="d-flex flex-column justify-content-center align-items-center rounded needs-validation" novalidate>
            <div class="mb-3 d-flex flex-wrap justify-content-center align-items-center gap-4">


                <div class="col-md-4">
                    <label for="patente" class="form-label text-light">Ingrese la patente</label>
                    <input type="text" class="form-control form-control-lg w-100" id="patente" name="patente" required
                        placeholder="Ej AA1 23BB" pattern="[A-Z]{3} [0-9]{3}">
                    <div class="invalid-feedback">
                        Ingresá una patente valida.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="marca" class="form-label text-light">Ingrese la marca</label>
                    <input type="text" class="form-control form-control-lg w-100" placeholder="Ford" id="marca"
                        name="marca" required minlength="2" maxlength="20" pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\s]+">
                    <div class="invalid-feedback">
                        Ingresá una marca valida.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="modelo" class="form-label text-light">Ingrese el modelo</label>
                    <input type="number" class="form-control form-control-lg w-100" placeholder="2000" id="modelo"
                        name="modelo" required min="0" max="9999">
                    <div class="invalid-feedback">
                        Ingresá un modelo valido.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="dni" class="form-label text-light">Ingrese el dni del dueño</label>
                    <input type="number" class="form-control form-control-lg w-100" placeholder="42849200" id="dni"
                        name="dni" required min="0" max="99999999">
                    <div class="invalid-feedback">
                        Ingresá un telefono valido.
                    </div>
                </div>

            </div>
            <button type="submit" class="btn btn-light mb-3">Buscar</button>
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