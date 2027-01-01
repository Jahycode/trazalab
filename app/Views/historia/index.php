<?= $this->extend('plantilla') ?>

<?= $this->section('contenido') ?>
<form class="buscador" data-api="<?= site_url('api/v1/modems') ?>">
    <div>
        <label for="esn">ESN</label>
        <input class="campo" id="esn" name="esn" maxlength="20" autocomplete="off" spellcheck="false" autofocus required>
    </div>
    <button class="boton">Buscar</button>
</form>

<p class="mensaje-error" id="aviso" role="alert" hidden></p>

<div id="resultado" hidden>
    <dl class="ficha">
        <dt>ESN</dt>
        <dd><strong data-dato="esn"></strong></dd>
        <dt>Etapa actual</dt>
        <dd><span class="etiqueta" data-dato="etapa"></span></dd>
        <dt>Lote</dt>
        <dd data-dato="lote"></dd>
        <dt>SIM</dt>
        <dd data-dato="sim"></dd>
        <dt>N.° de ingresos</dt>
        <dd data-dato="ingresos"></dd>
        <dt>N.° de fallas</dt>
        <dd data-dato="fallas"></dd>
    </dl>
    <div id="ingresos"></div>
</div>

<!-- Moldes: no se ven en la página. El JavaScript copia uno por cada mantención, etapa y falla. -->
<template id="molde-ingreso">
    <details class="ingreso">
        <summary>
            <span data-dato="titulo"></span> <span class="etiqueta" data-dato="estado"></span>
            <small data-dato="fallas"></small>
        </summary>
        <div class="tabla-ancha">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Etapa</th>
                        <th>Resultado</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </details>
</template>

<template id="molde-etapa">
    <tr>
        <td><button type="button" class="flecha" aria-expanded="false" hidden></button><span data-dato="fecha"></span></td>
        <td class="detalle">
            <span data-dato="etapa"></span>
            <small class="visto nombradas" data-dato="fallas"></small>
            <small class="visto" data-dato="pruebas"></small>
            <small class="visto" data-dato="pendientes"></small>
            <small data-dato="nota"></small>
        </td>
        <td><span class="resultado" data-dato="resultado"></span></td>
        <td data-dato="usuario"></td>
    </tr>
</template>

<template id="molde-panel">
    <tr class="panel" hidden>
        <td></td>
        <td colspan="3">
            <table class="soluciones">
                <thead>
                    <tr>
                        <th>Falla</th>
                        <th>Solución</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </td>
    </tr>
</template>

<template id="molde-solucion">
    <tr>
        <td data-dato="falla"></td>
        <td data-dato="solucion"></td>
    </tr>
</template>
<?= $this->endSection() ?>
