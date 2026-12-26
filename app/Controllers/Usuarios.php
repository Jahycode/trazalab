<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

/**
 * Gestión de usuarios. Las rutas solo dejan entrar al supervisor.
 */
class Usuarios extends BaseController
{
    public function index(): string
    {
        return view('usuarios/index', [
            'titulo'   => 'Usuarios',
            'usuarios' => model(UsuarioModel::class)->listar(),
        ]);
    }
}
