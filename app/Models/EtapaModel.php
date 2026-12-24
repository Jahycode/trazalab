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
        $sql = <<<'SQL'

            SQL;

        // Mientras no haya consulta, la página avisa que no hay datos.
        if (trim($sql) === '') {
            return [];
        }

        return $this->db->query($sql)->getResultArray();
    }
}
