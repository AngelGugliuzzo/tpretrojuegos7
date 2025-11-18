<?php

class consola{
    protected $id;
    protected $marca;
    protected $imagen;
    protected $descripcion;

    
    public function get_X_consola(string $nombre_tabla){
        
        $nombre_tabla = "consolas";
        
        // 1. Obtener la conexión
        $conexion = (new Conexion())->getConexion();

        // 2. Definir la consulta
        $query = "SELECT * FROM $nombre_tabla";

        // 3. Preparar la consulta
        $PDOStatament = $conexion->prepare($query);
        $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);

        // 4. Ejecutar la consulta. 
        // CORRECCIÓN CLAVE: Eliminar el bloque de array vacío y asegurar el punto y coma.
        $PDOStatament->execute(); 

        /*
        Este bloque de array causaba el error de sintaxis y fue removido:
        [
            "nombre_tabla" => $nombre_tabla
        ]
        */

        // 5. Obtener todos los resultados
        $result = $PDOStatament->fetchAll(); 

        if (!$result){
            return []; // Devolver un array vacío si no hay resultados
        }
        return $result;
    }


    /**
     * Getters...
     */ 
    public function getId()
    {
        return $this->id;
    }
    // ... (El resto de los Getters son correctos)
    public function getMarca()
    {
        return $this->marca;
    }
    public function getImagen()
    {
        return $this->imagen;
    }
    public function getDescripcion()
    {
        return $this->descripcion;
    }
}
?>
 
?>