<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\Exceptions\PageNotFoundException;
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
        if (! $this->validateData($this->enviado(config('Trazalab')->dominioCorreo), $this->reglas() + $this->reglasClave())) {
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
     * Muestra el formulario con los datos de una cuenta.
     */
    public function editar(string $id): string
    {
        return $this->formulario([], $this->buscar($id));
    }

    /**
     * Revisa lo que llegó del formulario y guarda los cambios.
     */
    public function actualizar(string $id): RedirectResponse|string
    {
        $usuario = $this->buscar($id);
        $id      = (int) $usuario['id'];

        if (! $this->validateData($this->enviado($this->dominio($usuario)), $this->reglas($id))) {
            return $this->formulario($this->validator->getErrors(), $usuario);
        }

        $datos  = $this->validator->getValidated();
        $nombre = trim($datos['nombre']);

        // Una casilla sin marcar no se envía: si no llegó, la cuenta queda inactiva.
        $activo = $this->request->getPost('activo') === '1' ? 1 : 0;

        // Así siempre queda al menos un supervisor que pueda entrar: el que está haciendo el cambio.
        if ($id === (int) session('usuario')['id'] && ($activo === 0 || $datos['perfil'] !== 'supervisor')) {
            return $this->formulario(['general' => 'No puedes desactivar tu propia cuenta ni cambiarle el perfil.'], $usuario);
        }

        if (! model(UsuarioModel::class)->actualizar($id, $nombre, $datos['correo'], $datos['perfil'], $activo)) {
            return $this->formulario(['general' => 'No se pudo guardar el usuario.'], $usuario);
        }

        return redirect()->to('usuarios')->with('mensaje', "Se guardaron los cambios de {$nombre}.");
    }

    /**
     * La cuenta que indica la dirección. Si no existe, muestra la página de error 404.
     */
    private function buscar(string $id): array
    {
        return model(UsuarioModel::class)->buscarPorId((int) $id) ?? throw PageNotFoundException::forPageNotFound();
    }

    /**
     * Lo que llegó del formulario, con el correo completo: ahí solo se escribe lo que va antes de la @.
     */
    private function enviado(string $dominio): array
    {
        $datos = $this->request->getPost();

        if (is_string($datos['correo'] ?? null) && trim($datos['correo']) !== '') {
            // Si alguien escribió también el dominio, no se repite.
            $datos['correo'] = str_ireplace('@' . $dominio, '', trim($datos['correo'])) . '@' . $dominio;
        }

        return $datos;
    }

    /**
     * El dominio de una cuenta que ya existe. Para las nuevas se usa el de la configuración.
     */
    private function dominio(array $usuario): string
    {
        return substr(strrchr($usuario['correo'], '@'), 1);
    }

    /**
     * Lo que se exige a cada campo y el mensaje que ve la persona si no se cumple.
     * Al editar, el correo de la misma cuenta no cuenta como repetido.
     */
    private function reglas(int $id = 0): array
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
                'rules'  => 'required|string|regex_match[/^[a-z0-9._-]+@[^@]+$/i]|valid_email|max_length[150]|is_unique[usuarios.correo,id,' . $id . ']',
                'errors' => [
                    'required'    => 'Escribe el correo.',
                    'regex_match' => 'Usa solo letras sin tilde, números, punto, guion o guion bajo.',
                    'valid_email' => 'Revisa el correo: no puede empezar ni terminar con punto, ni llevar dos seguidos.',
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
        ];
    }

    /**
     * La contraseña inicial se pide solo al crear la cuenta.
     */
    private function reglasClave(): array
    {
        return [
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
     * Arma el formulario, vacío o con los datos de una cuenta. Conserva lo escrito, menos las contraseñas.
     */
    private function formulario(array $errores = [], ?array $usuario = null): string
    {
        $dominio = $usuario === null ? config('Trazalab')->dominioCorreo : $this->dominio($usuario);
        $escrito = $usuario ?? ['nombre' => '', 'correo' => '', 'perfil' => '', 'activo' => 1];

        if ($this->request->is('post')) {
            foreach (['nombre', 'correo', 'perfil', 'activo'] as $campo) {
                $valor           = $this->request->getPost($campo);
                $escrito[$campo] = is_string($valor) ? $valor : '';
            }
        }

        $escrito['correo'] = str_ireplace('@' . $dominio, '', $escrito['correo']);

        return view('usuarios/formulario', [
            'titulo'  => $usuario === null ? 'Nuevo usuario' : 'Editar usuario',
            'id'      => $usuario['id'] ?? null,
            'dominio' => $dominio,
            'escrito' => $escrito,
            'errores' => $errores,
        ]);
    }
}
