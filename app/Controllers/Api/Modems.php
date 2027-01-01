<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ModemModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * API de módems. Responde con datos en JSON, no con páginas.
 */
class Modems extends BaseController
{
    // Etapas donde se arregla lo que se encontró.
    private const REPARAN = ['En diagnóstico y reparación', 'En diagnóstico L2'];

    // Estados donde no se revisa el módem: espera su salida o ya se fue.
    private const SALIDAS = [
        'Listo para entrega',
        'Por enviar a reparación externa',
        'En terreno',
        'Enviado a reparación externa',
        'Dado de baja',
    ];

    /**
     * GET api/v1/modems/{esn}/historia
     */
    public function historia(string $esn): ResponseInterface
    {
        $modelo = model(ModemModel::class);
        $modem  = $modelo->buscarPorEsn($esn);

        if ($modem === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'No hay ningún módem con ese ESN.']);
        }

        // Las fallas y las pruebas se leen primero: así, toda etapa que mencionan ya está en la historia.
        $fallas  = $modelo->fallas($esn);
        $pruebas = $modelo->pruebasFallidas($esn);

        return $this->response->setJSON([
            'esn'          => $modem['esn'],
            'activo'       => (bool) $modem['activo'],
            'lote'         => $modem['lote'],
            'sim'          => $modem['sim'],
            'proveedor'    => $modem['proveedor'],
            'mantenciones' => $this->agrupar($modelo->historia($esn), $fallas, $pruebas),
        ]);
    }

    /**
     * La consulta repite los datos de la mantención en cada etapa.
     * Aquí quedan una sola vez, con la lista de sus fallas y la de sus etapas adentro.
     */
    private function agrupar(array $filas, array $fallas, array $pruebas): array
    {
        $mantenciones = [];
        $mantencionDe = [];     // a qué mantención pertenece cada etapa
        $noPasadas    = [];     // las pruebas que no se pasaron en cada etapa

        foreach ($pruebas as $prueba) {
            $noPasadas[$prueba['etapa_id']][] = [
                'prueba' => $prueba['prueba'],
                'partes' => $prueba['partes'] === null ? [] : explode(',', $prueba['partes']),
            ];
        }

        foreach ($filas as $fila) {
            $id = (int) $fila['id'];

            // La primera vez que aparece una mantención, guarda sus datos.
            $mantenciones[$id] ??= [
                'id'            => $id,
                'razon_ingreso' => $fila['razon_ingreso'],
                'fecha_ingreso' => $fila['fecha_ingreso'],
                'fecha_salida'  => $fila['fecha_salida'],
                'fallas'        => [],
                'etapas'        => [],
            ];

            // Y en cada vuelta le agrega una etapa.
            $mantenciones[$id]['etapas'][] = [
                'id'               => (int) $fila['etapa_id'],
                'etapa'            => $fila['etapa'],
                'fecha_inicio'     => $fila['fecha_inicio'],
                'fecha_fin'        => $fila['fecha_fin'],
                'usuario'          => $fila['usuario'],
                'firmware'         => $fila['firmware'],
                'requiere_recarga' => (bool) $fila['requiere_recarga'],
                'observacion'      => $fila['observacion'],
                'pruebas_fallidas' => $noPasadas[$fila['etapa_id']] ?? [],
            ];
            $mantencionDe[$fila['etapa_id']] = $id;
        }

        // Cada falla va en su mantención, con el id de la etapa donde se detectó y donde se resolvió.
        foreach ($fallas as $falla) {
            $mantenciones[$mantencionDe[$falla['etapa_deteccion_id']]]['fallas'][] = [
                'falla'        => $falla['falla'],
                'solucion'     => $falla['solucion'],
                'detectada_en' => (int) $falla['etapa_deteccion_id'],
                'resuelta_en'  => $falla['etapa_solucion_id'] === null ? null : (int) $falla['etapa_solucion_id'],
            ];
        }

        // Con todo agrupado, decide cómo terminó cada etapa. La primera del recorrido es la última de la lista.
        foreach ($mantenciones as &$mantencion) {
            $primera = array_key_last($mantencion['etapas']);

            foreach ($mantencion['etapas'] as $i => &$etapa) {
                $etapa['resultado'] = $this->resultado($etapa, $mantencion['fallas'], $i === $primera);
            }
            unset($etapa);
        }
        unset($mantencion);

        // Saca los id que se usaron para agrupar, así el JSON queda como lista.
        return array_values($mantenciones);
    }

    /**
     * Cómo terminó una etapa: OK, Falla, N/A o En curso. Se calcula de los datos, no se guarda.
     */
    private function resultado(array $etapa, array $fallas, bool $esPrimera): string
    {
        $encontradas = array_filter($fallas, static fn ($falla) => $falla['detectada_en'] === $etapa['id']);
        $resueltas   = array_filter($fallas, static fn ($falla) => $falla['resuelta_en'] === $etapa['id']);

        // Reparación y L2 arreglan: ahí solo cuenta lo que encontraron y no quedó resuelto en la misma etapa.
        // En las demás cuenta todo lo que se encontró.
        $sinResolver = in_array($etapa['etapa'], self::REPARAN, true)
            ? array_diff_key($encontradas, $resueltas)
            : $encontradas;

        if ($sinResolver !== [] || $etapa['pruebas_fallidas'] !== []) {
            return 'Falla';
        }

        if ($resueltas !== []) {
            return 'OK';
        }

        if ($etapa['fecha_fin'] === null) {
            return 'En curso';
        }

        // Si L2 no encontró ni resolvió nada, solo decidió a dónde mandar el módem.
        // Cuando es la primera etapa de la mantención, en cambio, sí lo revisó completo.
        $soloDerivo = $etapa['etapa'] === 'En diagnóstico L2' && ! $esPrimera;

        return $soloDerivo || in_array($etapa['etapa'], self::SALIDAS, true) ? 'N/A' : 'OK';
    }
}
