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
