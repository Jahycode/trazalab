<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\HTTP\RedirectResponse;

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

    /**
     * Muestra el formulario vacío.
     */
    public function nuevo(): string
    {
        return $this->formulario();
    }

    /**
     * Revisa lo que llegó del formulario y crea la cuenta.
     */
    public function crear(): RedirectResponse|string
    {
        // 1. Si algo no cumple, vuelve al formulario con lo escrito y sus mensajes.
        if (! $this->validate($this->reglas())) {
            return $this->formulario($this->validator->getErrors());
        }

        $datos  = $this->validator->getValidated();
        $nombre = trim($datos['nombre']);

        // 2. La contraseña se convierte en hash antes de llegar a la base.
        $hash = password_hash($datos['clave'], PASSWORD_DEFAULT);

        // 3. Guarda y vuelve a la lista.
        if (! model(UsuarioModel::class)->crear($nombre, $datos['correo'], $hash, $datos['perfil'])) {
            return $this->formulario(['general' => 'No se pudo guardar el usuario.']);
        }

        return redirect()->to('usuarios')->with('mensaje', "Se creó la cuenta de {$nombre}.");
    }

    /**
     * Lo que se exige a cada campo y el mensaje que ve la persona si no se cumple.
     */
    private function reglas(): array
    {
        $perfiles = implode(',', array_keys(UsuarioModel::PERFILES));

        return [
            'nombre' => [
                'rules'  => 'required|string|max_length[100]',
                'errors' => [
                    'required'   => 'Escribe el nombre.',
                    'max_length' => 'El nombre puede tener hasta 100 caracteres.',
                ],
            ],
            'correo' => [
                'rules'  => 'required|string|valid_email|max_length[150]|is_unique[usuarios.correo]',
                'errors' => [
                    'required'    => 'Escribe el correo.',
                    'valid_email' => 'El correo no tiene un formato válido.',
                    'max_length'  => 'El correo puede tener hasta 150 caracteres.',
                    'is_unique'   => 'Ya hay una cuenta con ese correo.',
                ],
            ],
            'perfil' => [
                'rules'  => "required|string|in_list[{$perfiles}]",
                'errors' => [
                    'required' => 'Elige un perfil.',
                    'in_list'  => 'Elige un perfil de la lista.',
                ],
            ],
            'clave' => [
                'rules'  => 'required|string|min_length[8]|max_length[72]',
                'errors' => [
                    'required'   => 'Escribe una contraseña inicial.',
                    'min_length' => 'La contraseña debe tener al menos 8 caracteres.',
                    'max_length' => 'La contraseña puede tener hasta 72 caracteres.',
                ],
            ],
            'clave_repetida' => [
                'rules'  => 'required|string|matches[clave]',
                'errors' => [
                    'required' => 'Repite la contraseña.',
                    'matches'  => 'Las dos contraseñas no son iguales.',
                ],
            ],
        ];
    }

    /**
     * Arma el formulario. Conserva lo escrito, menos las contraseñas.
     */
    private function formulario(array $errores = []): string
    {
        $escrito = [];

        foreach (['nombre', 'correo', 'perfil'] as $campo) {
            $valor           = $this->request->getPost($campo);
            $escrito[$campo] = is_string($valor) ? $valor : '';
        }

        return view('usuarios/formulario', [
            'titulo'  => 'Nuevo usuario',
            'escrito' => $escrito,
            'errores' => $errores,
        ]);
    }
}
