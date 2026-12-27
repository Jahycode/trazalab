<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Recuperar la contraseña con un enlace que llega al correo.
 */
class Recuperacion extends BaseController
{
    /**
     * Muestra el formulario para pedir el enlace.
     */
    public function index(): string
    {
        return view('acceso/recuperar', ['titulo' => 'Recuperar contraseña']);
    }

    /**
     * Genera el enlace y lo envía, si el correo es de una cuenta activa.
     */
    public function pedir(): RedirectResponse
    {
        if (! $this->validate(['correo' => 'required|string|valid_email|max_length[150]'])) {
            return redirect()->to('recuperar')->with('error', 'Escribe un correo válido.');
        }

        $correo   = $this->validator->getValidated()['correo'];
        $usuarios = model(UsuarioModel::class);
        $usuario  = $usuarios->buscarPorCorreo($correo);

        // Tres enlaces seguidos por cuenta y después uno cada diez minutos, para que nadie llene de correos a otra persona.
        if ($usuario !== null && service('throttler')->check('recuperar_' . $usuario['id'], 3, 30 * MINUTE)) {
            // 1. El código del enlace: 32 bytes al azar, imposibles de adivinar.
            $codigo = bin2hex(random_bytes(32));

            // 2. En la base queda solo su hash y hasta cuándo sirve.
            $guardado = $usuarios->guardarRecuperacion(
                (int) $usuario['id'],
                hash('sha256', $codigo),
                date('Y-m-d H:i:s', strtotime('+30 minutes')),
            );

            if (! $guardado) {
                return redirect()->to('recuperar')->with('error', 'No se pudo guardar la solicitud.');
            }

            // 3. El código completo viaja solo en el enlace.
            $this->enviar($correo, site_url('recuperar/' . $codigo));
        }

        // El mensaje es siempre el mismo, para no revelar qué correos tienen cuenta.
        return redirect()->to('ingreso')
            ->with('mensaje', 'Si ese correo tiene una cuenta activa, recibirás un enlace. Vence en 30 minutos.');
    }

    /**
     * Abre el enlace: si sigue vigente, muestra el formulario para elegir la contraseña.
     */
    public function elegir(string $codigo): RedirectResponse|string
    {
        if ($this->cuenta($codigo) === null) {
            return $this->enlaceInvalido();
        }

        return $this->formulario($codigo);
    }

    /**
     * Guarda la contraseña nueva. Vuelve a revisar el enlace, porque pudo vencer mientras la escribía.
     */
    public function cambiar(string $codigo): RedirectResponse|string
    {
        $usuario = $this->cuenta($codigo);

        if ($usuario === null) {
            return $this->enlaceInvalido();
        }

        if (! $this->validate(UsuarioModel::REGLAS_CLAVE)) {
            $errores = $this->validator->getErrors();

            return $this->formulario($codigo, reset($errores));
        }

        $claveHash = password_hash($this->validator->getValidated()['clave'], PASSWORD_DEFAULT);

        if (! model(UsuarioModel::class)->cambiarClave((int) $usuario['id'], $claveHash)) {
            return $this->formulario($codigo, 'No se pudo guardar la contraseña.');
        }

        return redirect()->to('ingreso')
            ->with('mensaje', 'Tu contraseña quedó cambiada. Ya puedes entrar.')
            ->with('correo', $usuario['correo']);
    }

    /**
     * La cuenta a la que pertenece el enlace. En la base está solo el hash, así que se busca por él.
     */
    private function cuenta(string $codigo): ?array
    {
        return model(UsuarioModel::class)->buscarPorRecuperacion(hash('sha256', $codigo), date('Y-m-d H:i:s'));
    }

    private function formulario(string $codigo, ?string $error = null): string
    {
        return view('acceso/nueva_clave', ['titulo' => 'Elige tu contraseña', 'codigo' => $codigo, 'error' => $error]);
    }

    private function enlaceInvalido(): RedirectResponse
    {
        return redirect()->to('recuperar')->with('error', 'El enlace ya se usó o venció. Pide uno nuevo.');
    }

    /**
     * Por ahora anota el enlace en writable/logs, solo en desarrollo. Después saldrá por correo.
     */
    private function enviar(string $correo, string $enlace): void
    {
        if (ENVIRONMENT === 'development') {
            log_message('info', "Enlace de recuperación para {$correo}: {$enlace}");
        }
    }
}
