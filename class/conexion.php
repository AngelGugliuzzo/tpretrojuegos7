<?php
//atributos constantesç
//coneccion PDO (no funciona mysqli con POO) 
class Conexion {
    public const DB_SERVER = "localhost";
    public const DB_USER = "root";
    public const DB_PASS = "";
    public const DB_NAME = "retro3";

    //self::, las constantes se llaman con self

    const DB_DNS = "mysql:host=" . self::DB_SERVER . ";dbname=" . self::DB_NAME . ";charset=utf8mb4";
 //"mysql:host=" es el nombre de la base, si cambia la base cambio el nombre
    //atributo tipo poo, con objetos es un poco mas seguro que la coneccion habitual

    protected PDO $db; //, pdo php data objets

    public function __construct()
    {
        try{
            $this->db = new PDO(self::DB_DNS, self::DB_USER,self::DB_PASS);
          
            } catch (Exception $e) {
                die("error al conectar la base de datos");//corta la operacion y manda mensaje
            }   //altgr y el boton al lado dell cero da esta barra \

    }

    //metodo get para llamar la coneccion
    public function getConexion() {
        return $this->db;
    }
    


}

?>