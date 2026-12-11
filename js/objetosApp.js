// mis-objetos.php: lista, busca, cambia disponibilidad y elimina los objetos del usuario
const tarjetas = document.getElementById('tarjetas');
const mensaje = document.getElementById('mensaje');
const buscarForm = document.getElementById('buscarForm');
const objetoInput = document.getElementById('objetoInput');
const todosBtn = document.getElementById('todosBtn');

function mostrar(texto, tipo) {
    mensaje.innerHTML = '';
    if (!texto) return;
    const aviso = document.createElement('div');
    aviso.className = 'alert alert-' + tipo + ' d-inline-block mb-0';
    aviso.textContent = texto;
    mensaje.appendChild(aviso);
}

// crea un elemento con texto seguro (nunca interpreta HTML de la base de datos)
function el(etiqueta, clase, texto) {
    const nodo = document.createElement(etiqueta);
    if (clase) nodo.className = clase;
    if (texto !== undefined) nodo.textContent = texto;
    return nodo;
}

function crearTarjeta(o) {
    const col = el('div', 'col-md-6 col-lg-4');
    const card = el('div', 'objeto-card h-100 d-flex flex-column');

    const foto = el('div', 'objeto-foto');
    if (o.imagen) {
        const img = document.createElement('img');
        img.src = 'uploads/' + encodeURIComponent(o.imagen);
        img.alt = o.nombre;
        foto.appendChild(img);
    } else {
        foto.appendChild(el('span', 'objeto-sinfoto', '🧰'));
    }
    card.appendChild(foto);

    const cuerpo = el('div', 'p-3 d-flex flex-column flex-grow-1');
    const estado = el('span', 'badge ' + (o.disponibilidad ? 'text-bg-success' : 'text-bg-secondary'),
        o.disponibilidad ? 'Disponible' : 'No disponible');
    const fila = el('div', 'd-flex justify-content-between align-items-start mb-2');
    fila.appendChild(el('small', 'text-muted', o.nombre_categoria || 'Sin categoría'));
    fila.appendChild(estado);
    cuerpo.appendChild(fila);

    cuerpo.appendChild(el('h5', 'fw-bold mb-1', o.nombre));
    cuerpo.appendChild(el('p', 'text-muted small mb-2', '📍 ' + o.ubicacion));
    cuerpo.appendChild(el('p', 'objeto-precio mb-3', '₡' + Number(o.precio_dia).toLocaleString('es-CR') + ' / día'));

    const acciones = el('div', 'mt-auto d-flex flex-wrap gap-2');
    const editar = el('a', 'btn btn-sm btn-warning fw-bold', 'Editar');
    editar.href = 'publicar.php?id=' + encodeURIComponent(o.id_objeto);
    acciones.appendChild(editar);

    const alternar = el('button', 'btn btn-sm btn-outline-dark', o.disponibilidad ? 'Marcar no disponible' : 'Marcar disponible');
    alternar.type = 'button';
    alternar.dataset.accion = 'disponibilidad';
    alternar.dataset.id = o.id_objeto;
    alternar.dataset.valor = o.disponibilidad ? '0' : '1';
    acciones.appendChild(alternar);

    const borrar = el('button', 'btn btn-sm btn-outline-danger', 'Eliminar');
    borrar.type = 'button';
    borrar.dataset.accion = 'eliminar';
    borrar.dataset.id = o.id_objeto;
    borrar.dataset.nombre = o.nombre;
    acciones.appendChild(borrar);

    cuerpo.appendChild(acciones);
    card.appendChild(cuerpo);
    col.appendChild(card);
    return col;
}

async function cargar(texto) {
    mostrar('');
    try {
        const url = 'api/objetos_listar.php' + (texto ? '?q=' + encodeURIComponent(texto) : '');
        const respuesta = await fetch(url);
        if (respuesta.status === 401) {
            window.location.href = 'login.php';
            return;
        }
        const datos = await respuesta.json();
        tarjetas.innerHTML = '';
        if (!datos.ok) {
            mostrar(datos.mensaje || 'No se pudieron cargar tus objetos.', 'danger');
            return;
        }
        if (datos.objetos.length === 0) {
            mostrar(texto ? 'No encontramos objetos con ese nombre.' : 'Aún no has publicado objetos. ¡Publica el primero!', 'info');
            return;
        }
        datos.objetos.forEach((o) => tarjetas.appendChild(crearTarjeta(o)));
    } catch (error) {
        mostrar('No se pudo conectar con el servidor.', 'danger');
    }
}

async function enviar(url, campos) {
    const cuerpo = new FormData();
    Object.keys(campos).forEach((k) => cuerpo.append(k, campos[k]));
    const respuesta = await fetch(url, { method: 'POST', body: cuerpo });
    if (respuesta.status === 401) {
        window.location.href = 'login.php';
        return null;
    }
    return respuesta.json();
}

tarjetas.addEventListener('click', async (evento) => {
    const boton = evento.target.closest('button[data-accion]');
    if (!boton) return;
    const texto = objetoInput.value.trim();
    try {
        if (boton.dataset.accion === 'eliminar') {
            if (!confirm('¿Eliminar "' + boton.dataset.nombre + '"? Esta acción no se puede deshacer.')) return;
            const datos = await enviar('api/objeto_eliminar.php', { id_objeto: boton.dataset.id });
            if (!datos) return;
            await cargar(texto);
            mostrar(datos.mensaje, datos.ok ? 'success' : 'danger');
        } else if (boton.dataset.accion === 'disponibilidad') {
            const datos = await enviar('api/objeto_disponibilidad.php', { id_objeto: boton.dataset.id, disponibilidad: boton.dataset.valor });
            if (!datos) return;
            if (datos.ok) {
                await cargar(texto);
            } else {
                mostrar(datos.mensaje, 'danger');
            }
        }
    } catch (error) {
        mostrar('No se pudo conectar con el servidor.', 'danger');
    }
});

buscarForm.addEventListener('submit', (evento) => {
    evento.preventDefault();
    cargar(objetoInput.value.trim());
});

todosBtn.addEventListener('click', () => {
    objetoInput.value = '';
    cargar('');
});

cargar('');
