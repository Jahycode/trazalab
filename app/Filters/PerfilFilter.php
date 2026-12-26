<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Deja pasar solo a los perfiles que indica la ruta. Va siempre después del filtro "sesion".
 */
class PerfilFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $permitidos = $arguments ?? [];

        if (! in_array(session('usuario')['perfil'], $permitidos, true)) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('acceso/sin_permiso', ['titulo' => 'Sin acceso']));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
