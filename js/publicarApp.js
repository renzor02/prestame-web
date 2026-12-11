// publicar.php: envía el formulario (crear o editar un objeto) al servidor sin recargar la página
const form = document.getElementById('objetoForm');

if (form) {
    const mensaje = document.getElementById('mensaje');
    const boton = document.getElementById('guardarBtn');
    const textoBoton = boton.textContent;
    const MAX_FOTO = 2 * 1024 * 1024;
    const TIPOS = ['image/jpeg', 'image/png', 'image/webp'];

    function mostrar(texto, tipo) {
        mensaje.innerHTML = '';
        const aviso = document.createElement('div');
        aviso.className = 'alert alert-' + tipo + ' mb-0';
        aviso.textContent = texto;
        mensaje.appendChild(aviso);
    }

    form.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        // validación de la foto antes de enviar
        const foto = document.getElementById('imagen').files[0];
        if (foto && !TIPOS.includes(foto.type)) {
            mostrar('La foto debe ser JPG, PNG o WEBP.', 'danger');
            return;
        }
        if (foto && foto.size > MAX_FOTO) {
            mostrar('La foto pesa más de 2 MB.', 'danger');
            return;
        }

        boton.disabled = true;
        boton.textContent = 'Guardando...';
        try {
            const respuesta = await fetch('api/objeto_guardar.php', { method: 'POST', body: new FormData(form) });
            if (respuesta.status === 401) {
                window.location.href = 'login.php';
                return;
            }
            const datos = await respuesta.json();
            if (datos.ok) {
                mostrar(datos.mensaje, 'success');
                setTimeout(() => { window.location.href = 'mis-objetos.php'; }, 900);
            } else {
                mostrar(datos.mensaje || 'No se pudo guardar.', 'danger');
                boton.disabled = false;
                boton.textContent = textoBoton;
            }
        } catch (error) {
            mostrar('No se pudo conectar con el servidor.', 'danger');
            boton.disabled = false;
            boton.textContent = textoBoton;
        }
    });
}
