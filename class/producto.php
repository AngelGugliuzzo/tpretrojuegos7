<?php

 require_once "Conexion.php";
 require_once "Categorias.php"; 

class Producto
{
    protected $id;
    protected $portada;
    protected $categoria_id; // Clave foránea, el ID de la tabla Categorias
    protected $consola;
    protected $titulo;
    protected $publicacion;
    protected $puntuacion;
    protected $bajada;

    // METODOS DE CONSULTA


    public function catalogo_x_categoria(int $categoria_id): array
    {
        $catalogo = [];
        $parametros = [];
        $conexion = (new Conexion())->getConexion();

        $query="SELECT * FROM productos WHERE categoria_id = $categoria_id";
       // $parametros['categoria_id'] = $categoria_id;

            //3- preparar la coneccion
            $PDOStatament = $conexion->prepare($query);
            //4-llamar a la clase categorias, esta cateorias_x_d
            $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
            //5- ejecutar la consulta
             $PDOStatament->execute();//saco $parametros
            //6- convertir lo que viene desde mysql en un array asociativo
            $catalogo = $PDOStatament->fetchAll();

        return $catalogo;

    }

    public function producto_x_id (int $idProducto): ?self
    {
        $conexion = (new Conexion())->getConexion();
        
        $query = "SELECT * FROM productos WHERE id = :idProducto"; //en vez de :, puse $ delante de id productos
        
        $PDOStatament = $conexion->prepare($query);

         $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
       
         $PDOStatament->execute(
            [
                "idProducto" => $idProducto
            ]
         );
       
         $result = $PDOStatament->fetch();

         if (!$result){
            return null;
         }
            return $result;
        
    }

/**armamos un get categoria, asociado a este producto  */
    public function getCategoria(): ?Categorias
    {
        $categoria = new Categorias();

        
        //llamamos al metodo get_x_id pasandole la clave foranea
        return $categoria->get_x_id($this->categoria_id);
    }

//metodo para obtener el nombre de la categoria facilmente

    public function getNombreCategoria(): string
    {     
   //1. se obtiene el objeto Categoria (llamando a getCategoria) 
    $categoria = $this->getCategoria();
   //2. si el objeto existe, devuelve su nombre, sino un mensaje de error
   return $categoria ? $categoria->getNombre() : "Categoria Desconocida";

    }


    /**
     * Get the value of id
     */ 
    public function getId():int
    {
        return $this->id;
    }
 
    /**
     * Get the value of portada
     */ 
    public function getPortada(): string
    {
        return $this->portada;
    }
    /**
     * Get the value of categoria_id
     */ 
    public function getCategoria_id(): int
    {
        return $this->categoria_id;
    }
    /**
     * Get the value of consola
     */ 
    public function getConsola(): string
    {
        return $this->consola;
    }
    /**
     * Get the value of titulo
     */ 
    public function getTitulo(): string
    {
        return $this->titulo;
    }
    /**
     * Get the value of publicacion
     */ 
    public function getPublicacion(): string
    {
        return $this->publicacion;
    }
    /**
     * Get the value of puntuacion
     */ 
    public function getPuntuacion(): string
    {
        return $this->puntuacion;
    }
    /**
     * Get the value of bajada
     */ 
    public function getBajada(): string
    {
        return $this->bajada;
    }
}

        ?>