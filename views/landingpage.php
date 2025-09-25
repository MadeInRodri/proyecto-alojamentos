<?php
    require_once '../config/database.php';
    require_once '../controllers/accomodationController.php';
    require_once __DIR__. '/../controllers/loginController.php';
    require_once __DIR__ . '/../controllers/userController.php';
    // $data_accommodations = AccomodationController::getAccomodations();

    session_start();

    $user_accommodations = UserController::getUserAccommodations($_SESSION['id_user']);
    $other_accommodations = UserController::getOtherAccommodations($_SESSION['id_user']);

    if(!isset($_SESSION['name_user']) || !isset($_SESSION['id_user'])){
        header("Location: ../index.php");
    }

    if(isset($_POST['logout'])){

        LoginController::logout();
    }

    if(isset($_POST['delete_id'])){
        $id_accommodation = $_POST['delete_id'];
        $id_user = $_SESSION['id_user'];
        UserController::deleteUserAccommodation($id_user,$id_accommodation);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if(isset($_POST['add_id'])){
        $id_accommodation = $_POST['add_id'];
        $id_user = $_SESSION['id_user'];
        UserController::addUserAccommodation($id_user,$id_accommodation);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../styles/landingpage.css">

    <title>Inicio</title>
</head>

<header>
    <img src="../public/img/hotel.jpg" alt="hotel">
</header>
<nav class="container d-flex align-items-center justify-content-between">
    <h2>Bienvenido <?php echo $_SESSION['name_user']?>!</h2>
    <form action="" method="post">
        <button class=" btn btn-light" name="logout">Cerrar Sesión</button>
    </form>
</nav>
<main class=" container">
    <section class=" mt-3">
        <h3>Mis alojamientos:</h3>

        <article class="d-flex gap-3 flex-wrap justify-content-center justify-content-lg-start ">
            <?php if(count($user_accommodations) > 0){ ?>
            <?php foreach($user_accommodations as $accommodation){ ?>
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="<?php echo $accommodation['imagen_url']; ?>" alt="Card image cap">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $accommodation['nombre']; ?></h5>
                    <p class="card-text"><?php echo $accommodation['descripcion']; ?></p>
                    <p class="card-text">Calificación: <span
                            class="text-success text fw-bolder"><?php echo $accommodation['calificacion']; ?></span></p>
                    <form action="" method="post">
                        <button href="#" class="btn btn-danger" name="delete_id"
                            value="<?php echo $accommodation['id']; ?>">Eliminar</button>
                    </form>
                </div>
            </div>
            <?php }?>
            <?php }else{?>
            <p>No Hay alojamientos agregados</p>
            <?php } ?>

        </article>
    </section>
    <section class=" mt-3">
        <h3>Alojamientos disponibles:</h3>
        <article class="d-flex gap-3 flex-wrap justify-content-center justify-content-lg-start">

            <?php if(count($other_accommodations) > 0){ ?>
            <?php foreach($other_accommodations as $accommodation){ ?>
            <div class="card" style="width: 18rem;">
                <img class="card-img-top" src="../public/img/alojamiento.jpg" alt="Card image cap">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $accommodation['nombre']; ?></h5>
                    <p class="card-text"><?php echo $accommodation['descripcion']; ?></p>
                    <p class="card-text">Calificación: <span
                            class="text-success text fw-bolder"><?php echo $accommodation['calificacion']; ?></span></p>
                    <form action="" method="post">
                        <button href="#" class="btn btn-success" name="add_id"
                            value="<?php echo $accommodation['id']; ?>">Agregar</button>
                    </form>
                </div>
            </div>
            <?php }?>
            <?php }else{?>
            <p>No Hay alojamientos para agregar</p>
            <?php } ?>
        </article>
    </section>
</main>

<footer class=" bg-dark text-light h-100 p-5 mt-3">
    <h4>Muchas gracias por preferirnos</h4>
</footer>
</body>

</html>