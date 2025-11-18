<?php

/* Esto es en particular.php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
Esta línea de código PHP asigna un valor a la variable $id usando el operador ternario ? :.
 Primero, verifica si la variable $_GET['id'] existe y no es nula usando isset(). 
 Si existe, toma su valor y lo convierte a un número entero ((int)). Si no existe, 
 asigna el valor \(0\) a $id. $id = ...: Asigna el resultado de la expresión a la variable
$id.isset($_GET['id']): Comprueba si existe un parámetro llamado id en la URL (enviado a través del
método GET) y si su valor no es nulo.?: Separa la condición del resultado en caso de que sea
verdadera.(int)$_GET['id']: Si la condición es verdadera, convierte el valor de $_GET['id'] a un 
tipo de dato entero. Esto asegura que se trabaja con un número y ayuda a prevenir errores.
:: Separa el resultado verdadero del resultado falso.0: 
Si la condición es falsa (es decir, $_GET['id'] no está definida o es nula), se asigna el valor 0 a
la variable $id. En resumen, la línea de código establece un valor predeterminado de \(0\) para $id
si no se proporciona un parámetro id en la URL, y si se proporciona, toma ese valor, lo convierte a 
entero y lo guarda en la variable. */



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

    /**
     * Devuelve el listado completo de productos o filtrado por categoria.
     * @param int|null $categoria_id El ID de la categoría para filtrar (opcional).
     * @return array Un array de objetos Producto.
     */
    public function catalogo_x_categoria(?int $categoria_id = null): array
    {
        $catalogo = [];
        $parametros = [];

        $conexion = (new Conexion())->getConexion();
        
        // Query base
        $query = "SELECT * FROM productos";
        
        // Agregar filtro si se pasa un ID de categoría
        if ($categoria_id !== null) {
            $query .= " WHERE categoria_id = :categoria_id";
            $parametros['categoria_id'] = $categoria_id;
        }

        $PDOStatament = $conexion->prepare($query);
        $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatament->execute($parametros);

        $catalogo = $PDOStatament->fetchAll();
        return $catalogo;
    }

    /**
     * Devuelve los datos de un producto en particular por su ID.
     * @param int $idProducto El ID del producto a buscar.
     * @return self|null Un objeto Producto o null si no existe.
     */
    public function producto_x_id(int $idProducto): ?self
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT * FROM productos WHERE id = :idProducto";

        $PDOStatament = $conexion->prepare($query);
        $PDOStatament->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatament->execute(
            [
                "idProducto" => $idProducto
            ]
        );

        $result = $PDOStatament->fetch();

        if(!$result){
            return null;
        }

        return $result;
    }

    /* MÉTODO CLAVE PARA LA RELACIÓN: "Lazy Loading" */

    /**
     * Trae el objeto Categoria asociado a este producto.
     * Usa la propiedad $this->categoria_id para buscar los datos.
     * @return Categorias|null El objeto Categoria.
     */
    public function getCategoria(): ?Categorias
    {
        // Creamos una nueva instancia de la clase Categoria
        $categoria = new Categorias();
        
        // Llamamos al método get_x_id, pasándole nuestra clave foránea
        return $categoria->get_x_id($this->categoria_id);
    }
    
    // MÉTODO AUXILIAR PARA OBTENER EL NOMBRE DE LA CATEGORÍA FÁCILMENTE
    public function getNombreCategoria(): string
    {
        // 1. Obtiene el objeto Categoria (llamando a getCategoria())
        $categoria = $this->getCategoria();
        
        // 2. Si el objeto existe, devuelve su nombre, sino un mensaje de error
        return $categoria ? $categoria->getNombre() : "Categoría Desconocida";
    }

    // GETTERS (propiedades simples)

    public function getId(): int
    {
        return $this->id;
    }

    public function getPortada(): string
    {
        return $this->portada;
    }
    
    public function getConsola(): string
    {
        return $this->consola;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getPublicacion(): string
    {
        return $this->publicacion;
    }

    public function getPuntuacion(): int
    {
        return $this->puntuacion;
    }

    public function getBajada(): string
    {
        return $this->bajada;
    }
    
    public function getCategoriaId(): int
    {
        return $this->categoria_id;
    }
}