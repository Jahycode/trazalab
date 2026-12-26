<?php

namespace App\Filters;

use App\Models\UsuarioModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Revisa que la persona haya ingresado y que su cuenta siga activa antes de mostrarle una página.
 */
class SesionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->has('usuario')) {
            return redirect()->to('ingreso');
        }

        // Vuelve a leer la cuenta: el supervisor pudo desactivarla o cambiarle el perfil.
        $usuario = model(UsuarioModel::class)->buscarPorId((int) session('usuario')['id']);

        if ($usuario === null || ! $usuario['activo']) {
            session()->remove('usuario');

            return redirect()->to('ingreso')->with('error', 'Tu cuenta ya no está activa. Habla con tu supervisor.');
        }

        session()->set('usuario', [
            'id'     => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'perfil' => $usuario['perfil'],
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
