// CONFIGURADOR DE PC - GESTIÓN DE COMPONENTES

document.addEventListener('DOMContentLoaded', function() {
    // Obtener todos los botones seleccionar
    const botonesSeleccionar = document.querySelectorAll('.btn-seleccionar');

    // Añadir event listener a cada botón
    botonesSeleccionar.forEach((btn, index) => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Obtener el tipo de componente
            const card = this.closest('.componente-card');
            const titulo = card.querySelector('.componente-titulo span.es').textContent;
            
            // Mostrar modal con opciones
            mostrarModalComponentes(titulo, index);
        });
    });

    // Event listener para cerrar modal al hacer clic fuera
    document.addEventListener('click', function(e) {
        const modal = document.querySelector('.modal-componentes');
        if (modal && !modal.contains(e.target) && !e.target.classList.contains('btn-seleccionar')) {
            cerrarModal();
        }
    });
});

/**
 * Muestra el modal con opciones de componentes
 * @param {string} tipoComponente - Tipo de componente seleccionado
 * @param {number} indice - Índice del componente
 */
function mostrarModalComponentes(tipoComponente, indice) {
    // Crear o reutilizar modal existente
    let modal = document.querySelector('.modal-componentes');
    
    if (!modal) {
        modal = document.createElement('div');
        modal.className = 'modal-componentes';
        document.body.appendChild(modal);
    }

    // Limpiar contenido anterior
    modal.innerHTML = '';

    // Crear contenedor del modal
    const contenidoModal = document.createElement('div');
    contenidoModal.className = 'modal-contenido';
    
    // Header del modal
    const header = document.createElement('div');
    header.className = 'modal-header';
    header.innerHTML = `
        <h2>${tipoComponente}</h2>
        <button class="btn-cerrar-modal">&times;</button>
    `;

    // Lista de componentes (vacía, se llenará con BBDD)
    const lista = document.createElement('div');
    lista.className = 'modal-lista';
    lista.innerHTML = '<p class="modal-cargando">Cargando componentes...</p>';

    // Añadir elementos al contenedor
    contenidoModal.appendChild(header);
    contenidoModal.appendChild(lista);
    modal.appendChild(contenidoModal);

    // Mostrar modal
    modal.style.display = 'flex';

    // Event listener para cerrar
    const btnCerrar = header.querySelector('.btn-cerrar-modal');
    btnCerrar.addEventListener('click', cerrarModal);

    // Aquí se cargarán los datos de la BBDD más tarde
    cargarComponentesBBDD(tipoComponente, lista, indice);
}

/**
 * Carga los componentes desde la BBDD
 * @param {string} tipoComponente - Tipo de componente
 * @param {HTMLElement} contenedor - Contenedor donde mostrar los componentes
 * @param {number} indice - Índice del componente
 */
function cargarComponentesBBDD(tipoComponente, contenedor, indice) {
    // Mapeo de tipos de componentes a IDs de categoría
    const categoriasMap = {
        'Procesadores': 1,
        'Tarjetas gráficas': 2,
        'Placas base': 3,
        'Memoria RAM': 4,
        'Almacenamiento': 5
    };

    const idCategoria = categoriasMap[tipoComponente];
    
    if (!idCategoria) {
        contenedor.innerHTML = '<p class="modal-error">Categoría no válida</p>';
        return;
    }

    // Llamar al endpoint PHP para obtener los componentes
    fetch(`get_componentes.php?categoria=${idCategoria}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text().then(text => {
                console.log('Response text:', text);
                return JSON.parse(text);
            });
        })
        .then(data => {
            console.log('Data recibida:', data);
            if (data && !data.error) {
                mostrarComponentes(data, contenedor, indice);
            } else {
                contenedor.innerHTML = '<p class="modal-vacio">No hay componentes disponibles para esta categoría</p>';
            }
        })
        .catch(error => {
            console.error('Error completo:', error);
            contenedor.innerHTML = `<p class="modal-error">Error: ${error.message}</p>`;
        });
}


/**
 * Muestra los componentes en el modal
 * @param {Array} componentes - Array de componentes
 * @param {HTMLElement} contenedor - Contenedor donde mostrar
 * @param {number} indiceComponente - Índice del componente seleccionado
 */
function mostrarComponentes(componentes, contenedor, indiceComponente) {
    contenedor.innerHTML = '';

    if (componentes.length === 0) {
        contenedor.innerHTML = '<p class="modal-vacio">No hay componentes disponibles</p>';
        return;
    }

    componentes.forEach(componente => {
        const item = document.createElement('div');
        item.className = 'modal-item';
        const imagenUrl = componente.imagen ? `${componente.imagen}&v=${Date.now()}` : '';
        const imagenHtml = imagenUrl ? `<img src="${imagenUrl}" alt="${componente.nombre}" class="modal-item-imagen">` : '';
        const stockClass = componente.stock > 0 ? '' : 'sin-stock';
        const stockText = componente.stock > 0 ? `Stock: ${componente.stock}` : 'Sin stock';
        
        // Formatear especificaciones
        let especificacionesHtml = '';
        if (componente.especificaciones) {
            try {
                const specs = JSON.parse(componente.especificaciones);
                especificacionesHtml = '<ul class="specs-list">';
                for (let key in specs) {
                    especificacionesHtml += `<li><strong>${key}:</strong> ${specs[key]}</li>`;
                }
                especificacionesHtml += '</ul>';
            } catch (e) {
                // Si no es JSON, mostrar como texto
                especificacionesHtml = `<p class="modal-item-especificaciones">${componente.especificaciones}</p>`;
            }
        }
        
        item.innerHTML = `
            ${imagenHtml}
            <div class="modal-item-info">
                <h4>${componente.nombre}</h4>
                <p class="modal-item-descripcion">${componente.descripcion || ''}</p>
                ${especificacionesHtml}
                <div class="modal-item-footer">
                    <p class="modal-item-precio"><strong>${componente.precio}€</strong></p>
                    <p class="modal-item-stock ${stockClass}">${stockText}</p>
                </div>
            </div>
            <button class="btn-seleccionar-componente ${stockClass}" data-id="${componente.id_componente}" ${componente.stock <= 0 ? 'disabled' : ''}>
                Seleccionar
            </button>
        `;

        item.querySelector('.btn-seleccionar-componente').addEventListener('click', function() {
            seleccionarComponente(componente, indiceComponente);
        });

        contenedor.appendChild(item);
    });
}

/**
 * Selecciona un componente y actualiza la tarjeta
 * @param {Object} componente - Datos del componente seleccionado
 * @param {number} indice - Índice del componente en la lista
 */
function seleccionarComponente(componente, indice) {
    // Obtener todas las tarjetas
    const cards = document.querySelectorAll('.componente-card');
    const cardSeleccionada = cards[indice];

    // Actualizar el texto de "Sin seleccionar" con el componente elegido
    const elementoSeleccion = cardSeleccionada.querySelector('.componente-seleccion');
    elementoSeleccion.textContent = componente.nombre;

    // Actualizar el icono con la imagen del componente si existe
    const icono = cardSeleccionada.querySelector('.componente-icon');
    if (icono && componente.imagen) {
        const imgUrl = `${componente.imagen}&v=${Date.now()}`;
        icono.innerHTML = `<img src="${imgUrl}" alt="${componente.nombre}" class="componente-icon-img">`;
    }

    // Guardar datos del componente en la tarjeta (para uso posterior)
    cardSeleccionada.dataset.componenteId = componente.id_componente;
    cardSeleccionada.dataset.componentePrecio = componente.precio;

    // Actualizar precio total
    actualizarPrecioTotal();

    // Cerrar modal
    cerrarModal();
}

/**
 * Calcula y actualiza el precio total de la configuración
 */
function actualizarPrecioTotal() {
    const cards = document.querySelectorAll('.componente-card');
    let precioTotal = 0;
    const resumenLista = document.getElementById('resumen-lista');
    const items = [];

    cards.forEach(card => {
        const precio = parseFloat(card.dataset.componentePrecio) || 0;
        precioTotal += precio;

        const nombreSeleccion = card.querySelector('.componente-seleccion');
        const nombre = nombreSeleccion ? nombreSeleccion.textContent.trim() : '';
        if (precio > 0 && nombre && !/sin seleccionar/i.test(nombre)) {
            items.push({ nombre, precio });
        }
    });

    if (resumenLista) {
        if (items.length === 0) {
            resumenLista.innerHTML = '';
        } else {
            resumenLista.innerHTML = items.map(item => {
                const precioTexto = item.precio.toFixed(2).replace('.', ',') + ' €';
                return `
                    <div class="resumen-item">
                        <span class="resumen-item-nombre">${item.nombre}</span>
                        <span class="resumen-item-precio">${precioTexto}</span>
                    </div>
                `;
            }).join('');
        }
    }

    // Actualizar el elemento del precio
    const elementoPrecio = document.querySelector('.precio-total-valor');
    elementoPrecio.textContent = precioTotal.toFixed(2).replace('.', ',') + ' €';
}

/**
 * Cierra el modal de componentes
 */
function cerrarModal() {
    const modal = document.querySelector('.modal-componentes');
    if (modal) {
        modal.style.display = 'none';
    }
}
