document.addEventListener('DOMContentLoaded', () => {
    const formularios = document.querySelectorAll(
        'form[action$="api/login.php"], form[action$="api/crear_usuario.php"]'
    );

    formularios.forEach((form) => {
        const alerta = document.createElement('div');
        alerta.className = 'form-error';
        alerta.setAttribute('role', 'alert');
        alerta.style.display = 'none';
        form.prepend(alerta);

        const mostrarError = (msg) => {
            alerta.textContent = msg;
            alerta.style.display = 'block';
        };

        const limpiarError = () => {
            alerta.textContent = '';
            alerta.style.display = 'none';
        };

        form.addEventListener('submit', (evento) => {
            limpiarError();

            const nombre = form.querySelector('input[name="nombre"]');
            const correo = form.querySelector('input[name="correo"]');
            const telefono = form.querySelector('input[name="telefono"]');
            const contrasena = form.querySelector('input[name="contrasena"]');

            if (nombre && nombre.value.trim().length < 2) {
                evento.preventDefault();
                mostrarError('Ingresa tu nombre completo.');
                nombre.focus();
                return;
            }

            if (correo && !correo.value.trim()) {
                evento.preventDefault();
                mostrarError('Ingresa un correo electrónico válido.');
                correo.focus();
                return;
            }

            if (telefono && telefono.value.trim().replace(/\D+/g, '').length < 8) {
                evento.preventDefault();
                mostrarError('Ingresa un número de teléfono válido (mínimo 8 dígitos).');
                telefono.focus();
                return;
            }

            if (contrasena && contrasena.value.length < 6) {
                evento.preventDefault();
                mostrarError('La contraseña debe tener al menos 6 caracteres.');
                contrasena.focus();
            }
        });
    });
});