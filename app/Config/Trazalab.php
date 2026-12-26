<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Valores propios de TrazaLab. Se pueden cambiar en .env, por ejemplo: trazalab.dominioCorreo = 'otro.cl'
 */
class Trazalab extends BaseConfig
{
    // Lo que va después de la @ en los correos de las cuentas nuevas.
    public string $dominioCorreo = 'trazalab.test';
}
