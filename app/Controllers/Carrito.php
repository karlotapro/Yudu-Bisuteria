<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\UsuarioModel;
use CodeIgniter\Controller;

class Carrito extends BaseController
{
    // 1. Mostrar el Carrito de Compras
    public function index()
    {
        $session = session();
        $cart = $session->get('carrito') ?? [];

        $data = [
            'cart' => $cart,
            'total' => $this->calcularTotal($cart)
        ];

        return view('plantilla/header') . view('carrito/index', $data) . view('plantilla/footer');
    }

    // 2. Agregar un Producto al Carrito
    public function agregar($idProducto)
    {
        $session = session();
        $model = new ProductoModel();
        $producto = $model->find($idProducto);

        if (!$producto) {
            return redirect()->to(base_url('catalogo'))->with('error', 'Producto no encontrado.');
        }

        $cart = $session->get('carrito') ?? [];

        // Si el producto ya está en el carrito, sumamos cantidad
        if (isset($cart[$idProducto])) {
            $cart[$idProducto]['cantidad'] += 1;
            $cart[$idProducto]['subtotal'] = $cart[$idProducto]['cantidad'] * $cart[$idProducto]['precio'];
        } else {
            // Si es nuevo, lo agregamos
            $cart[$idProducto] = [
                'id'       => $producto['idProducto'],
                'nombre'   => $producto['nombre'],
                'precio'   => $producto['precio'],
                'imagen'   => $producto['imagen'],
                'cantidad' => 1,
                'subtotal' => $producto['precio']
            ];
        }

        $session->set('carrito', $cart);
        return redirect()->to(base_url('catalogo'))->with('mensaje', '¡Producto agregado al carrito!');
    }

    // 3. Eliminar un elemento del carrito
    public function eliminar($idProducto)
    {
        $session = session();
        $cart = $session->get('carrito') ?? [];

        if (isset($cart[$idProducto])) {
            unset($cart[$idProducto]);
            $session->set('carrito', $cart);
        }

        return redirect()->to(base_url('carrito'));
    }

    // 4. Procesar y Confirmar la Compra
    public function finalizar()
    {
        $session = session();
        $cart = $session->get('carrito') ?? [];

        // Verificar que haya sesión e ítems en el carrito
        if (!$session->get('logged_in')) {
            return redirect()->to(base_url('/'))->with('error', 'Debes iniciar sesión para comprar.');
        }

        if (empty($cart)) {
            return redirect()->to(base_url('catalogo'))->with('error', 'El carrito está vacío.');
        }

        $db = \Config\Database::connect();
        $idUsuario = $session->get('id_usuario');
        $total = $this->calcularTotal($cart);

        // A. Insertar Encabezado de la Venta
        $db->table('ventas')->insert([
            'id_usuario'  => $idUsuario,
            'total'       => $total,
            'metodo_pago' => 'Efectivo / Contraentrega'
        ]);

        $idVenta = $db->insertID();

        // B. Insertar Detalles de la Venta y Restar Stock
        $productoModel = new ProductoModel();
        foreach ($cart as $item) {
            $db->table('detalle_ventas')->insert([
                'id_venta'        => $idVenta,
                'idProducto'      => $item['id'],
                'cantidad'        => $item['cantidad'],
                'precio_unitario' => $item['precio'],
                'subtotal'        => $item['subtotal']
            ]);

            // Descontar del inventario
            $prodActual = $productoModel->find($item['id']);
            if ($prodActual) {
                $nuevoStock = max(0, $prodActual['stock'] - $item['cantidad']);
                $productoModel->update($item['id'], ['stock' => $nuevoStock]);
            }
        }

        // C. Vaciar el Carrito de la sesión
        $session->remove('carrito');

        // Redirigir al resumen/comprobante de compra
        return redirect()->to(base_url('carrito/resumen/' . $idVenta));
    }

    // 5. Mostrar el Comprobante Final con Datos del Cliente
    public function resumen($idVenta)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $db = \Config\Database::connect();

        // Obtener datos de la Venta
        $venta = $db->table('ventas')->where('id_venta', $idVenta)->get()->getRowArray();

        // Obtener datos del Cliente
        $usuarioModel = new UsuarioModel();
        $cliente = $usuarioModel->find($venta['id_usuario']);

        // Obtener detalle de productos
        $builder = $db->table('detalle_ventas');
        $builder->select('detalle_ventas.*, productos.nombre, productos.imagen');
        $builder->join('productos', 'productos.idProducto = detalle_ventas.idProducto');
        $builder->where('id_venta', $idVenta);
        $detalles = $builder->get()->getResultArray();

        $data = [
            'venta'    => $venta,
            'cliente'  => $cliente,
            'detalles' => $detalles
        ];

        return view('plantilla/header') . view('carrito/resumen', $data) . view('plantilla/footer');
    }

    private function calcularTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}