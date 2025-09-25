<?php
    session_start();
    require_once __DIR__  .'/controllers/loginController.php';

    if(isset($_POST['email'],$_POST['password'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

        LoginController::login($email,$password);
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
    <title>Ingresar</title>
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card p-4 shadow-sm" style="width: 25rem">
            <h3 class="card-title text-center mb-4">Inicie sesión</h3>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input type="email" class="form-control" placeholder="name@example.com" name="email" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control" placeholder="Password" name="password" />
                </div>
                <div class="text-center mb-3">
                    <a href="./views/register.php">¿No tiene una cuenta? ¡Creela!</a>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    Iniciar sesión
                </button>
            </form>
        </div>
    </div>
</body>

</html>