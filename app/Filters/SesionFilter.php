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
            return $this->rechazar();
        }

        // Vuelve a leer la cuenta: el supervisor pudo desactivarla o cambiarle el perfil.
        $usuario = model(UsuarioModel::class)->buscarPorId((int) session('usuario')['id']);

        if ($usuario === null || ! $usuario['activo']) {
            session()->remove('usuario');

            return $this->rechazar('Tu cuenta ya no está activa. Habla con tu supervisor.');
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

    /**
     * Una página manda a la persona al ingreso. La API responde 401 en JSON,
     * porque quien la llama espera datos y no una página.
     */
    private function rechazar(?string $mensaje = null): ResponseInterface
    {
        if (url_is('api/*')) {
            return service('response')->setStatusCode(401)->setJSON(['error' => $mensaje ?? 'Tienes que iniciar sesión.']);
        }

        $ingreso = redirect()->to('ingreso');

        return $mensaje === null ? $ingreso : $ingreso->with('error', $mensaje);
    }
}
