<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    // Cómo se muestra en pantalla cada valor de la columna perfil.
    public const PERFILES = [
        'tecnico'        => 'Técnico',
        'tecnico_senior' => 'Técnico senior',
        'supervisor'     => 'Supervisor',
    ];

    protected $table      = 'usuarios';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /**
     * Todos los usuarios: primero los activos y, dentro de cada grupo, los últimos creados.
     */
    public function listar(): array
    {
        $sql = 'SELECT 
                id,
                nombre,
                correo,
                perfil,
                activo
                FROM usuarios u 
                ORDER BY activo DESC,id DESC;';

        return $this->db->query($sql)->getResultArray();
    }

    /**
     * Crea una cuenta. Recibe el hash, nunca la contraseña escrita.
     */
    public function crear(string $nombre, string $correo, string $hash, string $perfil): bool
    {
        // Los signos ? se reemplazan en este orden: nombre, correo, hash y perfil.
        $sql = 'INSERT INTO usuarios (nombre, correo, clave_hash, perfil)
                VALUES (?, ?, ?, ?);';

        return $this->db->query($sql, [$nombre, $correo, $hash, $perfil]);
    }

    /**
     * Los datos de una cuenta, activa o no. Si no existe, devuelve null.
     */
    public function buscarPorId(int $id): ?array
    {
        $sql = 'SELECT
                id,
                nombre,
                correo,
                perfil,
                activo
                FROM usuarios
                WHERE id = ?;';

        return $this->db->query($sql, [$id])->getRowArray();
    }

    /**
     * Guarda los cambios de una cuenta. Con activo en 0, la persona ya no puede entrar.
     */
    public function actualizar(int $id, string $nombre, string $correo, string $perfil, int $activo): bool
    {
        // Los signos ? se reemplazan en este orden: nombre, correo, perfil, activo e id.
        $sql = 'UPDATE usuarios SET nombre = ?, correo = ?, perfil = ?, activo = ? WHERE id = ?;';

        return $this->db->query($sql, [$nombre, $correo, $perfil, $activo, $id]);
    }

    /**
     * Busca a la persona que intenta ingresar. Si no existe o está inactiva, devuelve null.
     * El controlador usa todas estas columnas.
     */
    public function buscarPorCorreo(string $correo): ?array
    {
        $sql = 'SELECT 
                id,
                nombre,
                perfil,
                clave_hash,
                intentos_fallidos,
                login_bloqueado_hasta
                FROM usuarios u
                WHERE correo = ?
                AND activo = 1; ';

        // El correo reemplaza al signo ? de la consulta.
        return $this->db->query($sql, [$correo])->getRowArray();
    }

    /**
     * Suma un intento fallido. Al quinto, bloquea la cuenta y vuelve a contar desde cero.
     */
    public function registrarFallo(int $id): void
    {
        $bloqueadoHasta = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        // El primer ? es la hora en que termina el bloqueo y el segundo, el id del usuario.
        $sql = 'UPDATE usuarios SET 
                login_bloqueado_hasta = IF(intentos_fallidos + 1 >= 5, ?, login_bloqueado_hasta),
                intentos_fallidos = IF(intentos_fallidos + 1 >=5, 0, intentos_fallidos + 1)
                WHERE id = ?;';

        $this->db->query($sql, [$bloqueadoHasta, $id]);
    }

    /**
     * La persona ingresó bien: borra los intentos fallidos y el bloqueo.
     */
    public function registrarIngreso(int $id): void
    {
        // El ? es el id del usuario.
        $sql = 'UPDATE usuarios SET intentos_fallidos = 0, login_bloqueado_hasta = NULL WHERE id = ?;';

        $this->db->query($sql, [$id]);
    }
}
