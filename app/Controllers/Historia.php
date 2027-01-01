<?php

namespace App\Controllers;

class Historia extends BaseController
{
    /**
     * Solo entrega la página vacía. Los datos los pide después el navegador a la API.
     */
    public function index(): string
    {
        return view('historia/index', ['titulo' => 'Historia de un módem']);
    }
}
