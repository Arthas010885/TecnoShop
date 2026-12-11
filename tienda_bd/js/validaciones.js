// ===== TecnoShop - Validaciones básicas del lado del cliente =====
// (El servidor PHP vuelve a validar todo; esto mejora la experiencia del usuario.)

const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

/** Muestra u oculta el mensaje de error bajo un campo. */
function marcar(campo, mensaje) {
    const msg = campo.closest('.campo, form').querySelector('.msg');
    if (mensaje) {
        campo.classList.add('invalido');
        if (msg) msg.textContent = mensaje;
        return false;
    }
    campo.classList.remove('invalido');
    if (msg) msg.textContent = '';
    return true;
}

function requerido(campo, nombre, max) {
    const valor = campo.value.trim();
    if (valor === '') return marcar(campo, `Debe completar ${nombre.toLowerCase()}.`);
    if (max && valor.length > max) return marcar(campo, `${nombre}: máximo ${max} caracteres.`);
    return marcar(campo, '');
}

function enteroMinimo(campo, nombre, minimo) {
    const valor = campo.value.trim();
    if (valor === '' || !Number.isInteger(Number(valor)) || Number(valor) < minimo) {
        return marcar(campo, `${nombre} debe ser un número entero mayor o igual a ${minimo}.`);
    }
    return marcar(campo, '');
}

/** Ejecuta las validaciones y cancela el envío si alguna falla. */
function validarAlEnviar(form, validar) {
    form.addEventListener('submit', (ev) => {
        if (!validar()) {
            ev.preventDefault();
            const primero = form.querySelector('.invalido');
            if (primero) primero.focus();
        }
    });
}

// ---------- Formulario de productos ----------
const formProducto = document.getElementById('formProducto');
if (formProducto) {
    const { nombre, descripcion, precio, stock } = formProducto.elements;
    validarAlEnviar(formProducto, () => {
        let ok = requerido(nombre, 'El nombre', 100);
        ok = requerido(descripcion, 'La descripción', 255) && ok;
        if (precio.value.trim() === '' || Number(precio.value) <= 0) {
            ok = marcar(precio, 'El precio debe ser mayor que 0.') && ok;
        } else {
            marcar(precio, '');
        }
        ok = enteroMinimo(stock, 'El stock', 0) && ok;
        return ok;
    });
}

// ---------- Formulario de clientes ----------
const formCliente = document.getElementById('formCliente');
if (formCliente) {
    const { nombre, email, direccion } = formCliente.elements;
    validarAlEnviar(formCliente, () => {
        let ok = requerido(nombre, 'El nombre', 100);
        if (ok && /\d/.test(nombre.value)) {
            marcar(nombre, 'El nombre no debe contener números.');
            ok = false;
        }
        ok = (regexEmail.test(email.value.trim())
            ? marcar(email, '')
            : marcar(email, 'Ingrese un email válido (ej: nombre@correo.cl).')) && ok;
        ok = requerido(direccion, 'La dirección', 200) && ok;
        return ok;
    });
}

// ---------- Formulario de compras ----------
const formCompra = document.getElementById('formCompra');
if (formCompra) {
    const { id_cliente, id_producto, cantidad } = formCompra.elements;
    const salidaTotal = document.getElementById('totalEstimado');
    const formatoCLP = new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP' });

    // Calcula el total estimado en pantalla al cambiar producto o cantidad
    function actualizarTotal() {
        const opcion = id_producto.selectedOptions[0];
        const precio = Number(opcion?.dataset.precio || 0);
        const cant = Number(cantidad.value) || 0;
        salidaTotal.textContent = formatoCLP.format(precio * cant);
    }
    id_producto.addEventListener('change', actualizarTotal);
    cantidad.addEventListener('input', actualizarTotal);

    validarAlEnviar(formCompra, () => {
        let ok = id_cliente.value ? marcar(id_cliente, '') : marcar(id_cliente, 'Seleccione un cliente.');
        ok = (id_producto.value ? marcar(id_producto, '') : marcar(id_producto, 'Seleccione un producto.')) && ok;
        const cantidadOk = enteroMinimo(cantidad, 'La cantidad', 1);
        ok = cantidadOk && ok;
        if (cantidadOk && id_producto.value) {
            const stock = Number(id_producto.selectedOptions[0].dataset.stock);
            if (Number(cantidad.value) > stock) {
                marcar(cantidad, `Solo hay ${stock} unidades disponibles.`);
                ok = false;
            }
        }
        return ok;
    });
}

// ---------- Formulario del reporte ----------
const formReporte = document.getElementById('formReporte');
if (formReporte) {
    validarAlEnviar(formReporte, () => enteroMinimo(formReporte.elements.minimo, 'El mínimo', 0));
}