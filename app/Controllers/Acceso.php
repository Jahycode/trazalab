<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;

class Acceso extends BaseController
{
    /**
     * Muestra el formulario de ingreso.
     */
    public function index(): RedirectResponse|string
    {
        if (session()->has('usuario')) {
            return redirect()->to('etapas');
        }

        return view('acceso/ingreso');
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
            return $this->rechazar();
        }

        $datos = $this->validator->getValidated();

        // 2. Busca a la persona y compara la contraseña con el hash guardado.
        $usuario = model(UsuarioModel::class)->buscarPorCorreo($datos['correo']);

        if ($usuario === null || ! password_verify($datos['clave'], $usuario['clave_hash'])) {
            return $this->rechazar();
        }

        // 3. Renueva el identificador de la sesión y recuerda quién ingresó.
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
     * El mensaje es siempre el mismo, para no revelar qué correos existen.
     */
    private function rechazar(): RedirectResponse
    {
        return redirect()->to('ingreso')->with('error', 'Correo o contraseña incorrectos.');
    }
}
