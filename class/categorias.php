<?php


require_once "Conexion.php";

class Categorias
{
    protected $id;
    protected $portada;
    protected $categoria_id; // Clave foránea, el ID de la tabla Categorias
    protected $consola;
    protected $titulo;
    protected $publicacion;
    protected $puntuacion;
    protected $bajada;
    protected $nombre;

   
    public function get_x_id(int $id): ?self
    {
        // 1. Llamar a la conexión
        $conexion = (new Conexion())->getConexion();

        // 2. Query - OJO: Seleccionamos todos los campos y filtramos por ID
        $query = "SELECT * FROM categorias WHERE id = :id";

        // 3. Preparar la conexión
        $PDOStatament = $conexion->prepare($query);

        // 4. Configurar el modo de fetch para que devuelva un objeto de esta clase
        $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);

        // 5. Ejecutar la consulta, pasando el ID
        $PDOStatament->execute(
            [
                "id" => $id
            ]
        );

        // 6. Obtener el resultado
        $result = $PDOStatament->fetch();

        // 7. Verificar si se encontró algo
        if (!$result) {
            return null;
        }

        return $result;
    }




//devolver los datos de un producto en particular, segun el id de categoria

    public function producto_x_id(int $idProducto) {
     //$catalogo = []; es solo un producto
//l-llmar a la coneccion 
    $conexion = (new Conexion())->getConexion();

//2-query //: es un marcador de posicion :idProducto
//no se colocaa directamente en la cadena SQL para evitar que alguien pueda manipular el valor 
//y asi evitar inyecciones de SQL. sirva para devolver un solo valor

$query="SELECT * FROM productos WhERE id = :idProducto";

//3- preparar la coneccion
$PDOStatament = $conexion->prepare($query);
//4-llamar a la clase COMIC
$PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
//5- ejecutar la consulta
$PDOStatament->execute(
[
    "idProducto"=>$idProducto
]
);
//6- convertir lo que viene desde mysql en un array asociativo
//$catalogo = $PDOStatament->fetchAll();//no devolvemos cadena, solo un solo valor
$result = $PDOStatament->fetch();//fetch, porque es uno solo, el otro es all
//return $catalogo;

if (!$result){
    return null;
}
return $result;

}



    /* GETTERS */

    /**
     * Get the value of id
     */ 
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Get the value of nombre
     */ 
    public function getNombre(): string
    {
        return $this->nombre;
    }
}


    
    
?>
