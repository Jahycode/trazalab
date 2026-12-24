<?php

namespace App\Controllers;

use App\Models\EtapaModel;

class Etapas extends BaseController
{
    public function index(): string
    {
        // 1. Le pide los datos al modelo.
        $etapas = model(EtapaModel::class)->cantidadPorEtapa();

        // 2. Se los entrega a la vista, que arma la página.
        return view('etapas/index', [
            'titulo' => 'Módems por etapa',
            'etapas' => $etapas,
        ]);
    }
}
