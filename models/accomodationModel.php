<?php
    require_once '../config/database.php';
class AccomodationModel{
    public $nombre, $descripcion, $direccion, $calificacion, $imagen_url;

    public function __construct($nombre, $descripcion, $direccion, $calificacion){
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->direccion = $direccion;
        $this->calificacion = $calificacion;
        $this->imagen_url = "../public/img/alojamiento.jpg";
    }

    public static function all(){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->query("SELECT id,nombre,descripcion,direccion, calificacion FROM alojamientos");
        
        $query->execute();
        $result = $query->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function save(){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->prepare("INSERT INTO alojamientos (nombre, descripcion, direccion, calificacion, imagen_url) values (?, ?, ?, ?, ?);");
        $result = $query->execute(["$this->nombre", "$this->descripcion", "$this->direccion", $this->calificacion, "$this->imagen_url"]);
        return $result;
    }
}