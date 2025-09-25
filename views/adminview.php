<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
    <title>Agregar alojamientos</title>
</head>

<body>
    <?php
        require_once "../controllers/accomodationController.php";
        session_start();
        if(!isset($_SESSION['name_user']) || !isset($_SESSION['id_user'])){
            header("Location: ../index.php");
        }
    ?>

    <main class="bg-light">
        <div class="container d-flex justify-content-center align-items-center min-vh-100">
            <div class="card p-4 shadow-sm" style="width: 50rem">
                <h3 class="card-title text-center mb-4">Bienvenido <?php echo $_SESSION['name_user']?>, Ingrese los
                    datos del nuevo alojamiento:
                </h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Nombre del lugar</label>
                        <input type="text" class="form-control" name="nombre" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción:</label>
                        <textarea class="form-control" name="descripcion" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dirección:</label>
                        <textarea class="form-control" name="direccion" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Calificación:</label>
                        <input type="number" min="0" max="5" step="0.1" class="form-control" name="calificacion" />
                    </div>
                    <button type="submit" class="btn btn-success">
                        Agregar alojamiento
                    </button>
                </form>
            </div>
        </div>
    </main>

    <?php
    if(isset($_POST['nombre'],$_POST['descripcion'],$_POST['direccion'],$_POST['calificacion'])){
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $direccion = $_POST['direccion'];
        $calificacion = $_POST['calificacion'];

        $accommodation = new AccomodationModel($nombre,$descripcion,$direccion,$calificacion);
        $mensaje = AccomodationController::createAccommodation($accommodation);
    }
    ?>
</body>

</html>