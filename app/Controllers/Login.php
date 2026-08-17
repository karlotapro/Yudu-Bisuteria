<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            if (session()->get('id_rol') == 1) {
                return redirect()->to(base_url('productos'));
            }
            return redirect()->to(base_url('catalogo'));
        }

        return view('login');
    }

    public function autenticar()
    {
        $session = session();
        $model = new UsuarioModel();

        $correo   = $this->request->getPost('correo');
        $password = $this->request->getPost('password');

        $usuario = $model->verificarUsuario($correo, $password);

        if ($usuario) {
            $sessionData = [
                'id_usuario' => $usuario['id_usuario'],
                'nombre'     => $usuario['nombre'],
                'correo'     => $usuario['correo'],
                'id_rol'     => $usuario['id_rol'],
                'logged_in'  => true
            ];

            $session->set($sessionData);

            if ($usuario['id_rol'] == 1) {
                return redirect()->to(base_url('productos'));
            } else {
                return redirect()->to(base_url('catalogo'));
            }
        } else {
            $session->setFlashdata('error', 'Correo o contraseña incorrectos.');
            return redirect()->to(base_url('/'));
        }
    }

    public function registro()
    {
        return view('registro');
    }

    public function registrarCliente()
    {
        $model = new UsuarioModel();

        $nombre   = $this->request->getPost('nombre');
        $correo   = $this->request->getPost('correo');
        $password = $this->request->getPost('password');

        $data = [
            'nombre'     => $nombre,
            'correo'     => $correo,
            'contraseña' => $password, // Guardamos texto plano para asegurar acceso
            'id_rol'     => 2
        ];

        $model->insert($data);

        $nuevoUsuario = $model->where('correo', $correo)->first();

        $sessionData = [
            'id_usuario' => $nuevoUsuario['id_usuario'],
            'nombre'     => $nuevoUsuario['nombre'],
            'correo'     => $nuevoUsuario['correo'],
            'id_rol'     => $nuevoUsuario['id_rol'],
            'logged_in'  => true
        ];

        session()->set($sessionData);

        return redirect()->to(base_url('catalogo'));
    }

    public function salir()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}