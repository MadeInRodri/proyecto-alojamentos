<?php

require_once __DIR__ . '/../models/userModel.php';

class UserController{
    
    public static function getUserAccommodations($id){
        try{
            $list_accommodation = UserModel::findAccommodationsByUser($id);
            return $list_accommodation;
        }
        catch(Error $error){
            return "Error al obtener los alojamientos: " . $error;
        }
    }

    public static function getOtherAccommodations($id){
        try{
            $list_accommodation = UserModel::findAccommodationsByNotUser($id);
            return $list_accommodation;
        }
        catch(Error $error){
            return "Error al obtener los alojamientos: " . $error;
        }
    }

    public static function addUserAccommodation($id_user,$id_accommodation){
        try{
            $result = UserModel::addAccommodationByUser($id_user,$id_accommodation);
            return $result;
        }
        catch(Error $error){
            return "Error al agregar el alojamiento: " . $error;
        }
    }
    public static function deleteUserAccommodation($id_user,$id_accommodation){
        try{
            $result = UserModel::deleteAccommodationByUser($id_user,$id_accommodation);
            return $result;
        }
        catch(Error $error){
            return "Error al Eliminar el alojamiento: " . $error;
        }
    }
    public static function addUserAccount(UserModel $user){
        try{
            $user->addUser($user);
            header('Location: ../index.php');
        }catch(Error $error){
            return "Error al crear la cuenta " . $error;
        }

    }
}