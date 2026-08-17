<?php
namespace App\Models;
use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'productos';
    protected $primaryKey = 'idProducto';
    protected $allowedFields = ['nombre', 'descripcion', 'precio', 'stock', 'imagen', 'idCategoria'];

    public function getProductosConCategoria()
    {
        return $this->select('productos.*, categorias.nombreCategoria')
                    ->join('categorias', 'categorias.idCategoria = productos.idCategoria')
                    ->findAll();
    }
}