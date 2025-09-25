<?php

require_once __DIR__ . '/../config/database.php';

class UserModel{
    private $nombre, $email, $contrasenia, $rol;

    public function __construct($nombre, $email, $contrasenia, $rol){
        $this->nombre = $nombre;
        $this->email = $email;
        $this->contrasenia = $contrasenia;
        $this->rol = $rol;
    }

    public static function findAccommodationsByUser($id){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->prepare("SELECT id, nombre, descripcion, direccion, calificacion, imagen_url from alojamientos inner join usuario_alojamiento on alojamientos.id = usuario_alojamiento.id_alojamiento where id_usuario = ?");
        $query->execute([$id]);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public static function findAccommodationsByNotUser($id){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->prepare("SELECT id, nombre, descripcion, direccion, calificacion, imagen_url from alojamientos left join usuario_alojamiento on alojamientos.id = usuario_alojamiento.id_alojamiento and id_usuario = ? where id_usuario is null;");
        $query->execute([$id]);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public static function findByEmailAndPassword($email, $password){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->prepare("SELECT id, nombre,email,contrasenia,rol from usuarios WHERE email = ? AND contrasenia = ?;");
        $query->execute([$email,$password]);
        $result = $query->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    public static function deleteAccommodationByUser($id,$id_accommodation){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->prepare("DELETE FROM usuario_alojamiento WHERE id_usuario = ? AND id_alojamiento = ?;");
        $result = $query->execute([$id,$id_accommodation]);
        return $result;
    }

    public static function addAccommodationByUser($id,$id_accommodation){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->prepare("INSERT INTO usuario_alojamiento (id_usuario,id_alojamiento) VALUES(?,?)");
        $result = $query->execute([$id,$id_accommodation]);
        return $result;
    }

    public function addUser(UserModel $user){
        $pdo = Connection::getInstance()->getConnection();
        $query = $pdo->prepare("INSERT INTO usuarios (nombre,email,contrasenia,rol) values (?,?,?,?);");
        $result = $query->execute(["$this->nombre","$this->email","$this->contrasenia","$this->rol"]);
        return $result;
    }
}