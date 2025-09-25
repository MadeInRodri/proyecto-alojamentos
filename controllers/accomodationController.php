<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/accomodationModel.php";

class AccomodationController{


    public static function getAccomodations(){
        try{
            $list_accommodation = AccomodationModel::all();
            return $list_accommodation;
        }
        catch(Error $error){
            return "Error al obtener los alojamientos: " . $error;
        }
    }

    public static function createAccommodation(AccomodationModel $accommodation){
        try{
            $accommodation->save();
            header('Location: ../index.php');
        }catch(Error $error){
            return "Error al guardar el alojamiento " . $error;
        }

    }

}