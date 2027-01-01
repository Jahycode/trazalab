// Abre y cierra el menú en el celular.
const botonMenu = document.querySelector('.boton-menu');
const menu = document.querySelector('.menu');

if (botonMenu) {
    botonMenu.addEventListener('click', () => {
        const abierto = menu.classList.toggle('abierto');
        botonMenu.setAttribute('aria-expanded', abierto);
    });
}

// Muestra u oculta las contraseñas de un formulario, para revisarlas antes de guardar.
const mostrarClaves = document.querySelector('.mostrar-claves');

if (mostrarClaves) {
    const claves = mostrarClaves.form.querySelectorAll('input[type="password"]');

    mostrarClaves.addEventListener('change', () => {
        claves.forEach((campo) => {
            campo.type = mostrarClaves.checked ? 'text' : 'password';
        });
    });
}

// En el correo de una cuenta solo se escribe lo que va antes de la @.
const correoCuenta = document.querySelector('.con-dominio .campo');

if (correoCuenta) {
    const dominio = correoCuenta.nextElementSibling.textContent.slice(1);

    correoCuenta.addEventListener('input', () => {
        const escrito = correoCuenta.value;
        let limpio = escrito
            .replace(/(.)@.*/, '$1')          // si pegan el correo completo, deja solo el comienzo
            .normalize('NFD')                 // separa las tildes de sus letras (á pasa a ser a + ´)
            .replace(/[^a-z0-9._-]/gi, '')    // y saca todo lo que no está permitido
            .toLowerCase();

        // Si por costumbre escriben también el dominio, se saca.
        if (limpio.endsWith(dominio)) {
            limpio = limpio.slice(0, -dominio.length);
        }

        if (limpio !== escrito) {
            const cursor = correoCuenta.selectionStart - (escrito.length - limpio.length);
            correoCuenta.value = limpio;
            correoCuenta.setSelectionRange(cursor, cursor);
        }
    });
}

// Historia de un módem: pide los datos a la API y los muestra sin recargar la página.
const buscador = document.querySelector('.buscador');

if (buscador) {
    const campo = buscador.elements.esn;
    const boton = buscador.querySelector('button');
    const aviso = document.querySelector('#aviso');
    const resultado = document.querySelector('#resultado');

    // Copia un molde de la página y escribe cada valor donde está su data-dato.
    const copiar = (molde) => document.querySelector(molde).content.firstElementChild.cloneNode(true);
    const escribir = (elemento, datos) => {
        for (const [nombre, valor] of Object.entries(datos)) {
            elemento.querySelector(`[data-dato="${nombre}"]`).textContent = valor;
        }
    };

    // "2026-12-18 13:28:27" pasa a "18-12-2026 13:28".
    const fecha = (texto) => {
        const [dia, hora] = texto.split(' ');

        return `${dia.split('-').reverse().join('-')} ${hora.slice(0, 5)}`;
    };

    const contar = (cantidad, nombre) => `${cantidad} ${nombre}${cantidad === 1 ? '' : 's'}`;
    const nombres = (fallas) => fallas.map(({ falla }) => falla).join(' · ');

    // Cada línea del panel que se abre: una falla y cómo se arregló.
    const filaSolucion = (falla, solucion, aparte = false) => {
        const fila = copiar('#molde-solucion');

        escribir(fila, { falla, solucion });
        fila.classList.toggle('aparte', aparte);

        return fila;
    };

    // Las filas de una etapa: la que se ve siempre y, si ahí se arregló algo, el panel que se abre debajo.
    const filasEtapa = (etapa, i, { etapas, fallas, fecha_salida: salida }) => {
        const fila = copiar('#molde-etapa');

        // Si el módem se derivó, muestra a dónde: es la etapa que siguió, la anterior en la lista.
        // Derivar es mandarlo a diagnóstico y reparación o a L2, y todo lo que L2 decide.
        const siguiente = etapas[i - 1]?.etapa ?? '';
        const derivado = siguiente !== '' && (etapa.etapa === 'En diagnóstico L2'
            || ['En diagnóstico y reparación', 'En diagnóstico L2'].includes(siguiente));

        // Las fallas de esta etapa: las que se arreglaron aquí, las que se arreglaron después y las que siguen sin arreglar.
        const arregladas = fallas.filter((falla) => falla.resuelta_en === etapa.id);
        const detectadas = fallas.filter((falla) => falla.detectada_en === etapa.id && falla.resuelta_en !== etapa.id);
        const despues = detectadas.filter((falla) => falla.resuelta_en !== null);
        const pendientes = detectadas.filter((falla) => falla.resuelta_en === null);
        const nombradas = nombres([...arregladas, ...despues]);

        const pruebas = etapa.pruebas_fallidas
            .map(({ prueba, partes }) => (partes.length === 0 ? prueba : `${prueba} (${partes.join(', ')})`));

        // El firmware se nombra en la reparación, si cambió, y en la inspección, si le toca recarga y no hay fallas que mostrar.
        const firmwareAntes = etapas.slice(i + 1).find(({ firmware }) => firmware !== null)?.firmware;
        const nota = [
            etapa.etapa === 'En inspección inicial' && etapa.requiere_recarga && etapa.resultado === 'OK'
                ? `Firmware ${etapa.firmware}: le toca recarga` : '',
            etapa.etapa === 'En diagnóstico y reparación' && etapa.firmware !== null
                && firmwareAntes !== undefined && etapa.firmware !== firmwareAntes
                ? `Firmware actualizado de ${firmwareAntes} a ${etapa.firmware}` : '',
            etapa.observacion ?? '',
        ];

        escribir(fila, {
            fecha: fecha(etapa.fecha_inicio),
            etapa: derivado ? `${etapa.etapa} → ${siguiente}` : etapa.etapa,
            fallas: nombradas !== '' && etapa.resultado === 'OK' ? `Resuelto: ${nombradas}` : nombradas,
            pruebas: pruebas.length === 0 ? '' : `No pasó: ${pruebas.join(', ')}`,
            pendientes: pendientes.map(({ falla }) => `${falla}: ${salida === null ? 'pendiente' : 'sin resolver'}`).join('\n'),
            nota: nota.filter((parte) => parte !== '').join(' · '),
            resultado: etapa.resultado,
            usuario: etapa.usuario ?? '—',
        });
        fila.querySelector('.resultado').dataset.valor = etapa.resultado;

        if (arregladas.length === 0) {
            return [fila];
        }

        // El panel dice cómo se arregló cada falla o, si se arregló después, en qué etapa.
        const panel = copiar('#molde-panel');
        const flecha = fila.querySelector('.flecha');

        panel.querySelector('tbody').append(
            ...arregladas.map(({ falla, solucion }) => filaSolucion(falla, solucion ?? 'Resuelta')),
            ...despues.map(({ falla, resuelta_en: id }) => {
                const donde = etapas.find((otra) => otra.id === id).etapa;

                return filaSolucion(falla, `Se arregló ${donde[0].toLowerCase()}${donde.slice(1)}`, true);
            }),
        );

        // Se abre con un clic en cualquier parte de la fila; la flecha permite hacerlo con el teclado.
        flecha.hidden = false;
        flecha.setAttribute('aria-label', `Fallas y solución, ${etapa.etapa}, ${fecha(etapa.fecha_inicio)}`);
        fila.classList.add('se-abre');
        fila.addEventListener('click', () => {
            panel.hidden = !panel.hidden;
            fila.classList.toggle('abierta', !panel.hidden);
            flecha.setAttribute('aria-expanded', !panel.hidden);
        });

        return [fila, panel];
    };

    // "2 fallas: Tapa dañada · Botón defectuoso". Con más de cuatro, nombra solo las tres primeras.
    const resumenFallas = ({ etapas, fallas, fecha_salida: salida }) => {
        if (fallas.length > 4) {
            return `${contar(fallas.length, 'falla')}: ${nombres(fallas.slice(0, 3))} y ${fallas.length - 3} más`;
        }

        if (fallas.length > 0) {
            return `${contar(fallas.length, 'falla')}: ${nombres(fallas)}`;
        }

        if (etapas.some(({ pruebas_fallidas: pruebas }) => pruebas.length > 0)) {
            return `No pasó una prueba, pero ${salida === null ? 'todavía no se encuentra' : 'no se encontró'} ninguna falla`;
        }

        return 'Sin fallas';
    };

    const bloqueIngreso = (mantencion, numero) => {
        const bloque = copiar('#molde-ingreso');
        const { etapas } = mantencion;
        const abierta = mantencion.fecha_salida === null;

        escribir(bloque, {
            titulo: `Ingreso ${numero} · ${fecha(mantencion.fecha_ingreso).slice(0, 10)} · ${mantencion.razon_ingreso}`,
            estado: abierta ? 'Abierta' : etapas[0].etapa,
            fallas: resumenFallas(mantencion),
        });
        bloque.querySelector('.etiqueta').classList.toggle('cerrada', !abierta);
        bloque.querySelector('tbody').append(...etapas.flatMap((etapa, i) => filasEtapa(etapa, i, mantencion)));

        return bloque;
    };

    const mostrar = (modem) => {
        const ingresos = modem.mantenciones;

        escribir(resultado.querySelector('.ficha'), {
            esn: modem.esn,
            etapa: ingresos.length > 0 ? ingresos[0].etapas[0].etapa : 'Sin mantenciones',
            lote: modem.lote,
            sim: modem.sim === null ? 'Sin SIM' : `${modem.sim} · ${modem.proveedor}`,
            ingresos: ingresos.length,
            fallas: ingresos.reduce((total, { fallas }) => total + fallas.length, 0),
        });

        // Llegan con el más reciente primero, por eso se numeran de mayor a menor. Solo ese parte abierto.
        const bloques = ingresos.map((mantencion, i) => bloqueIngreso(mantencion, ingresos.length - i));

        if (bloques.length > 0) {
            bloques[0].open = true;
        }

        document.querySelector('#ingresos').replaceChildren(...bloques);
        aviso.hidden = true;
        resultado.hidden = false;
    };

    const avisar = (texto) => {
        aviso.textContent = texto;
        aviso.hidden = false;
        resultado.hidden = true;
    };

    const buscar = async (esn) => {
        boton.disabled = true;

        try {
            const respuesta = await fetch(`${buscador.dataset.api}/${encodeURIComponent(esn)}/historia`);
            const datos = await respuesta.json();

            if (respuesta.ok) {
                mostrar(datos);
            } else {
                // La API explica el motivo: no existe ese ESN, la sesión terminó o la cuenta está desactivada.
                avisar(datos.error ?? 'No se pudo buscar. Intenta de nuevo.');
            }
        } catch {
            avisar('No se pudo buscar. Revisa tu conexión e intenta de nuevo.');
        } finally {
            boton.disabled = false;
        }
    };

    // Un ESN solo lleva letras, números y guion: lo demás se saca al escribir o pegar.
    campo.addEventListener('input', () => {
        const escrito = campo.value;
        const limpio = escrito.replace(/[^a-z0-9-]/gi, '');

        if (limpio !== escrito) {
            const cursor = campo.selectionStart - (escrito.length - limpio.length);
            campo.value = limpio;
            campo.setSelectionRange(cursor, cursor);
        }
    });

    buscador.addEventListener('submit', (evento) => {
        evento.preventDefault();    // sin esto, el navegador recargaría la página
        history.replaceState(null, '', `?esn=${encodeURIComponent(campo.value)}`);
        buscar(campo.value);
    });

    // Si la dirección ya trae un ESN, lo busca al abrir la página.
    const inicial = new URLSearchParams(location.search).get('esn');

    if (inicial) {
        campo.value = inicial;
        buscar(inicial);
    }
}
