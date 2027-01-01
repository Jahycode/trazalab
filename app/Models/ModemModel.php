<?php

namespace App\Models;

use CodeIgniter\Model;

class ModemModel extends Model
{
    protected $table      = 'modems';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /**
     * Los datos de un módem con la SIM que tiene puesta hoy. Devuelve null si el ESN no existe.
     */
    public function buscarPorEsn(string $esn): ?array
    {
        $sql = 'SELECT 
                mo.esn,
                mo.activo AS activo,
                lo.codigo AS lote,
                sim.iccid AS sim,
                pro.nombre AS proveedor
                FROM modems mo 
                LEFT JOIN asociaciones_sim t ON mo.id = t.modem_id AND t.vigente = 1
                JOIN lotes lo ON lo.id = mo.lote_id 
                LEFT JOIN sims sim ON sim.id = t.sim_id 
                LEFT JOIN proveedores pro ON pro.id = sim.proveedor_id 
                WHERE mo.esn = ?;';

        return $this->db->query($sql, [$esn])->getRowArray();
    }

    /**
     * Todas las etapas por las que ha pasado un módem, con la más reciente primero.
     * Devuelve una fila por etapa, con los datos de su mantención.
     */
    public function historia(string $esn): array
    {
        $sql = 'SELECT 
                man.id AS id,
                man.razon_ingreso,
                man.fecha_ingreso,
                man.fecha_salida,
                he.id AS etapa_id,
                e.nombre AS etapa,
                he.fecha_inicio,
                he.fecha_fin,
                he.observacion,
                u.nombre AS usuario,
                vf.codigo AS firmware,
                vf.requiere_recarga
                FROM mantenciones man
                JOIN modems mo ON mo.id = man.modem_id 
                LEFT JOIN historial_etapas he ON he.mantencion_id = man.id
                LEFT JOIN usuarios u ON u.id = he.usuario_id 
                LEFT JOIN versiones_firmware vf ON he.version_firmware_id = vf.id
                JOIN estados e ON he.estado_id = e.id
                WHERE mo.esn = ?
                ORDER BY he.id DESC;';

        return $this->db->query($sql, [$esn])->getResultArray();
    }

    /**
     * Las fallas de un módem, con la etapa en que se detectó cada una y la etapa en que se resolvió.
     */
    public function fallas(string $esn): array
    {
        $sql = 'SELECT
                mf.etapa_deteccion_id,
                mf.etapa_solucion_id,
                f.nombre AS falla,
                mf.solucion
                FROM mantencion_fallas mf
                JOIN fallas f ON f.id = mf.falla_id
                JOIN historial_etapas he ON he.id = mf.etapa_deteccion_id
                JOIN mantenciones man ON man.id = he.mantencion_id
                JOIN modems mo ON mo.id = man.modem_id
                WHERE mo.esn = ?
                ORDER BY mf.id;';

        return $this->db->query($sql, [$esn])->getResultArray();
    }

    /**
     * Las pruebas que un módem no pasó en cada etapa, con las partes que fallaron en el autotest.
     * Una prueba se puede repetir: cuenta el último intento.
     */
    public function pruebasFallidas(string $esn): array
    {
        $sql = 'WITH intentos AS (
                    SELECT
                    rp.id,
                    rp.etapa_id,
                    rp.prueba,
                    rp.resultado,
                    ROW_NUMBER() OVER (PARTITION BY rp.etapa_id, rp.prueba ORDER BY rp.id DESC) AS orden
                    FROM resultados_prueba rp
                    JOIN historial_etapas he ON he.id = rp.etapa_id
                    JOIN mantenciones man ON man.id = he.mantencion_id
                    JOIN modems mo ON mo.id = man.modem_id
                    WHERE mo.esn = ?
                )
                SELECT
                i.etapa_id,
                i.prueba,
                GROUP_CONCAT(pf.parte ORDER BY pf.parte) AS partes
                FROM intentos i
                LEFT JOIN partes_fallidas pf ON pf.resultado_id = i.id
                WHERE i.orden = 1 AND i.resultado = 0
                GROUP BY i.id, i.etapa_id, i.prueba
                ORDER BY i.id;';

        return $this->db->query($sql, [$esn])->getResultArray();
    }
}
