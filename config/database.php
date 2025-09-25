<?php

class Connection{
    private static $instance = null;
    private $pdo;
    public $data;

    private function __construct(){

        try{
            $dsn = "mysql:host=localhost;dbname=base_alojamientos;charset=utf8";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false
            ];

            $this->pdo = new PDO($dsn,"root","root",$options);
        }catch(PDOException $e){
            echo "Error al conectar... " . $e->getMessage();
        }
    }

    public static function getInstance(){
        if(!self::$instance){
            //si es la primera vez creamos la instancia
            self::$instance = new Connection();
        }

        //reutilizamos la instancia que ya existe 
        return self::$instance;
    }

    public function getConnection(){
        return $this->pdo;
    }
}