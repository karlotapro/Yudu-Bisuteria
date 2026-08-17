<?php
namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\CategoriaModel;

class Productos extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || session()->get('id_rol') != 1) {
            return redirect()->to(base_url('catalogo'));
        }

        $productoModel = new ProductoModel();
        $data['productos'] = $productoModel->getProductosConCategoria();

        return view('productos/index', $data);
    }

    public function crear()
    {
        if (!session()->get('logged_in') || session()->get('id_rol') != 1) {
            return redirect()->to(base_url('catalogo'));
        }

        $categoriaModel = new CategoriaModel();
        $data['categorias'] = $categoriaModel->findAll();

        return view('productos/crear', $data);
    }

    public function guardar()
    {
        if (!session()->get('logged_in') || session()->get('id_rol') != 1) {
            return redirect()->to(base_url('catalogo'));
        }

        $model = new ProductoModel();
        $file = $this->request->getFile('imagen');
        $nombreImagen = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $nombreImagen = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $nombreImagen);
        }

        $data = [
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock'),
            'idCategoria' => $this->request->getPost('idCategoria'),
            'imagen'      => $nombreImagen
        ];

        $model->insert($data);
        return redirect()->to(base_url('productos'));
    }

    public function editar($id)
    {
        if (!session()->get('logged_in') || session()->get('id_rol') != 1) {
            return redirect()->to(base_url('catalogo'));
        }

        $productoModel = new ProductoModel();
        $categoriaModel = new CategoriaModel();

        $data['producto'] = $productoModel->find($id);
        $data['categorias'] = $categoriaModel->findAll();

        return view('productos/editar', $data);
    }

    public function actualizar()
    {
        if (!session()->get('logged_in') || session()->get('id_rol') != 1) {
            return redirect()->to(base_url('catalogo'));
        }

        $model = new ProductoModel();
        $idProducto = $this->request->getPost('idProducto');
        
        $productoActual = $model->find($idProducto);
        $nombreImagen = $productoActual['imagen'];

        $file = $this->request->getFile('imagen');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $nombreImagen = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $nombreImagen);
        }

        $data = [
            'nombre'      => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'precio'      => $this->request->getPost('precio'),
            'stock'       => $this->request->getPost('stock'),
            'idCategoria' => $this->request->getPost('idCategoria'),
            'imagen'      => $nombreImagen
        ];

        $model->update($idProducto, $data);
        return redirect()->to(base_url('productos'));
    }

    public function eliminar($id)
    {
        if (!session()->get('logged_in') || session()->get('id_rol') != 1) {
            return redirect()->to(base_url('catalogo'));
        }

        $model = new ProductoModel();
        $model->delete($id);
        return redirect()->to(base_url('productos'));
    }
}