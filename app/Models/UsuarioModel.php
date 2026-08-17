<?php
namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'usuarios';
    protected $primaryKey    = 'id_usuario';
    protected $allowedFields = ['nombre', 'correo', 'contraseña', 'telefono', 'direccion', 'id_rol'];

    public function verificarUsuario($correo, $password)
    {
        // Buscamos al usuario por correo
        $usuario = $this->where('correo', trim($correo))->first();

        if ($usuario) {
            $passBD = $usuario['contraseña'];

            // Comparamos en texto plano, hash moderno o md5
            if ($password === $passBD || password_verify($password, $passBD) || md5($password) === $passBD) {
                return $usuario;
            }
        }

        return null;
    }
}