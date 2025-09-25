<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
    <title>Registrarse</title>
</head>

<body class="bg-light">
    <?php
        require_once __DIR__ . "/../controllers/userController.php";
        require_once __DIR__ . "/../models/userModel.php";
    ?>
    <main class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card p-4 shadow-sm" style="width: 25rem">
            <h3 class="card-title text-center mb-4">Registrese</h3>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nombre de usuario</label>
                    <input type="text" class="form-control" name="nombre" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input type="email" name="email" class="form-control" placeholder="nombre@correo.com" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="contrasenia" class="form-control" placeholder="Contraseña" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Tipo de usuario:</label>
                    <select class="form-control" name="rol">
                        <option value="user">Visitante</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
                <div class="text-center mb-3">
                    <a href="../index.php">¿Ya tiene una cuenta? ¡Ingrese!</a>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    Crear cuenta
                </button>
            </form>
        </div>
    </main>
    <?php
    if(isset($_POST['nombre'],$_POST['email'],$_POST['contrasenia'],$_POST['rol'])){
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $contrasenia = $_POST['contrasenia'];
        $rol = $_POST['rol'];

        $usuario = new UserModel($nombre,$email,$contrasenia,$rol);
        $mensaje = UserController::addUserAccount($usuario);
        echo "<script>console.log('{$mensaje}');</script>";
    }
    ?>
</body>

</html>