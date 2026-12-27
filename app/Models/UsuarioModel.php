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

    // Lo que se exige a una contraseña, al crear la cuenta y al recuperarla.
    public const REGLAS_CLAVE = [
        'clave' => [
            'rules'  => 'required|string|min_length[8]|max_length[72]',
            'errors' => [
                'required'   => 'Escribe una contraseña.',
                'min_length' => 'La contraseña debe tener al menos 8 caracteres.',
                'max_length' => 'La contraseña puede tener hasta 72 caracteres.',
            ],
        ],
        'clave_repetida' => [
            'rules'  => 'required|string|matches[clave]',
            'errors' => [
                'required' => 'Repite la contraseña.',
                'matches'  => 'Las dos contraseñas no son iguales.',
            ],
        ],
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
       
        $sql = 'UPDATE usuarios SET 
                nombre = ?, 
                correo = ?, 
                perfil = ?, 
                activo = ? 
                WHERE id = ?;';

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
                correo,
                perfil,
                clave_hash,
                intentos_fallidos,
                login_bloqueado_hasta
                FROM usuarios u
                WHERE correo = ?
                AND activo = 1; ';

        
        return $this->db->query($sql, [$correo])->getRowArray();
    }

    /**
     * Suma un intento fallido. Al quinto, bloquea la cuenta y vuelve a contar desde cero.
     */
    public function registrarFallo(int $id): void
    {
        $bloqueadoHasta = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        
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
        
        $sql = 'UPDATE usuarios SET 
                intentos_fallidos = 0, 
                login_bloqueado_hasta = NULL 
                WHERE id = ?;';

        $this->db->query($sql, [$id]);
    }

    /**
     * Guarda el enlace que pidió la persona: el hash de su código y la hora en que vence.
     */
    public function guardarRecuperacion(int $id, string $hash, string $venceEn): bool
    {
        
        $sql = 'UPDATE usuarios SET 
                clave_recuperacion_hash = ?, 
                recuperacion_vence_en = ? 
                WHERE id = ?;';

        return $this->db->query($sql, [$hash, $venceEn, $id]);
    }

    /**
     * La cuenta activa a la que pertenece un enlace vigente. Si el enlace no existe o ya venció, devuelve null.
     */
    public function buscarPorRecuperacion(string $hash, string $ahora): ?array
    {
        $sql = 'SELECT 
                id, 
                correo 
                FROM usuarios
                WHERE clave_recuperacion_hash = ?
                AND recuperacion_vence_en > ?
                AND activo = 1';

        return $this->db->query($sql, [$hash, $ahora])->getRowArray();
    }

    /**
     * Cambia la contraseña, borra el enlace para que no se use de nuevo y quita el bloqueo si lo había.
     */
    public function cambiarClave(int $id, string $claveHash): bool
    {
        $sql = 'UPDATE usuarios SET 
                clave_hash = ?, 
                clave_recuperacion_hash = NULL, 
                recuperacion_vence_en = NULL,
                intentos_fallidos = 0,
                login_bloqueado_hasta = NULL
                WHERE id = ?;';

        return $this->db->query($sql, [$claveHash, $id]);
    }
}
