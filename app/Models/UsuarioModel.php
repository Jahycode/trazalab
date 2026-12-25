<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /**
     * Busca a la persona que intenta ingresar. Si no existe o está inactiva, devuelve null.
     * El controlador usa cuatro columnas: id, nombre, perfil y clave_hash.
     */
    public function buscarPorCorreo(string $correo): ?array
    {
        $sql = 'SELECT id, nombre, perfil, clave_hash 
                FROM usuarios u
                WHERE correo = ?
                AND activo = 1; ';

        // El correo reemplaza al signo ? de la consulta.
        return $this->db->query($sql, [$correo])->getRowArray();
    }
}
