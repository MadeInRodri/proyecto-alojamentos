<?php

require_once __DIR__ ."/../models/userModel.php";
require_once __DIR__ . "/../config/database.php";

class LoginController{

    public static function login($email, $password){
        $user = UserModel::findByEmailAndPassword($email, $password);

        if($user){

            $role = $user['rol'];

            $_SESSION['name_user'] = $user['nombre'];
            $_SESSION['id_user'] = $user['id'];

            if($role == "admin"){
                header("Location: views/adminview.php");
            }
            else{
                header("Location: views/landingpage.php");
            }
        }
        else{
            echo "Correo o contraseña incorrectos";
        }
    }

    public static function logout(){
        session_start();
        session_destroy();
        session_unset();

        header("Location: ../index.php");
    }
}