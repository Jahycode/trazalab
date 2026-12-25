<?php

namespace App\Models;

use CodeIgniter\Model;

class EtapaModel extends Model
{
    protected $table      = 'estados';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /**
     * Cantidad de módems que hay ahora en cada etapa del laboratorio.
     * La vista espera dos columnas: etapa y cantidad.
     */
    public function cantidadPorEtapa(): array
    {
        $sql = 'SELECT
                    e.nombre AS etapa,
                    COUNT(mantencion_id) AS cantidad
                    FROM estados e
                    LEFT JOIN historial_etapas he ON e.id = he.estado_id AND he.en_curso = 1
                    WHERE e.id BETWEEN 1 AND 8
                    GROUP BY e.id, e.nombre ORDER BY e.id;';

        return $this->db->query($sql)->getResultArray();
    }
}
