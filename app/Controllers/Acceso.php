<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;

class Acceso extends BaseController
{
    // El mismo límite que usa UsuarioModel::registrarFallo().
    private const MAX_INTENTOS = 5;

    /**
     * Muestra el formulario de ingreso.
     */
    public function index(): RedirectResponse|string
    {
        if (session()->has('usuario')) {
            return redirect()->to('etapas');
        }

        return view('acceso/ingreso', ['titulo' => 'Ingreso']);
    }

    /**
     * Revisa el correo y la contraseña que llegan del formulario.
     */
    public function entrar(): RedirectResponse
    {
        // 1. Los datos tienen que venir completos y con el formato correcto.
        $reglas = [
            'correo' => 'required|string|valid_email|max_length[150]',
            'clave'  => 'required|string',
        ];

        if (! $this->validate($reglas)) {
            return $this->rechazar('Escribe tu correo y tu contraseña.');
        }

        $datos = $this->validator->getValidated();

        // 2. Busca a la persona y compara la contraseña con el hash guardado.
        $usuarios = model(UsuarioModel::class);
        $usuario  = $usuarios->buscarPorCorreo($datos['correo']);

        if ($usuario === null) {
            $estado = $this->contarDesconocido($datos['correo']);

            return $this->rechazar($this->mensajeFallo($estado));
        }

        if ($this->estaBloqueado($usuario)) {
            return $this->rechazar($this->mensajeFallo($usuario));
        }

        if (! password_verify($datos['clave'], $usuario['clave_hash'])) {
            $usuarios->registrarFallo((int) $usuario['id']);
            $usuario = $usuarios->buscarPorCorreo($datos['correo']);

            return $this->rechazar($this->mensajeFallo($usuario));
        }

        // 3. Entró bien: deja los intentos en cero.
        $usuarios->registrarIngreso((int) $usuario['id']);

        // 4. Renueva el identificador de la sesión y recuerda quién ingresó.
        session()->regenerate(true);
        session()->set('usuario', [
            'id'     => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'perfil' => $usuario['perfil'],
        ]);

        return redirect()->to('etapas');
    }

    /**
     * Cierra la sesión.
     */
    public function salir(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('ingreso');
    }

    /**
     * Una cuenta está bloqueada mientras no pase la hora guardada en la base.
     */
    private function estaBloqueado(array $usuario): bool
    {
        return $usuario['login_bloqueado_hasta'] !== null
            && $usuario['login_bloqueado_hasta'] > date('Y-m-d H:i:s');
    }

    /**
     * Lleva la misma cuenta para los correos que no existen. Si no lo hiciera,
     * el mensaje revelaría qué correos tienen cuenta. Se guarda en la caché, no en la base.
     */
    private function contarDesconocido(string $correo): array
    {
        $clave  = 'ingreso_' . md5(mb_strtolower($correo));
        $estado = cache($clave) ?? ['intentos_fallidos' => 0, 'login_bloqueado_hasta' => null];

        if (! $this->estaBloqueado($estado)) {
            $estado['intentos_fallidos']++;

            if ($estado['intentos_fallidos'] >= self::MAX_INTENTOS) {
                $estado = [
                    'intentos_fallidos'     => 0,
                    'login_bloqueado_hasta' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
                ];
            }

            cache()->save($clave, $estado, DAY);
        }

        return $estado;
    }

    /**
     * Dice cuántos intentos quedan o hasta qué hora dura el bloqueo.
     */
    private function mensajeFallo(array $estado): string
    {
        if ($this->estaBloqueado($estado)) {
            $hora = date('H:i', strtotime($estado['login_bloqueado_hasta'] . ' +1 minute'));

            return "Cuenta bloqueada por 5 intentos fallidos. Podrás intentar de nuevo a las {$hora}.";
        }

        $quedan = self::MAX_INTENTOS - $estado['intentos_fallidos'];

        return 'Correo o contraseña incorrectos. '
            . ($quedan === 1 ? 'Te queda 1 intento.' : "Te quedan {$quedan} intentos.");
    }

    /**
     * Vuelve al formulario con el mensaje y el correo escrito. La contraseña nunca se devuelve.
     */
    private function rechazar(string $mensaje): RedirectResponse
    {
        $correo = $this->request->getPost('correo');

        return redirect()->to('ingreso')
            ->with('error', $mensaje)
            ->with('correo', is_string($correo) ? $correo : '');
    }
}
